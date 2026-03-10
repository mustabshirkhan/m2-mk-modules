<?php

namespace MkMage\FlashShipping\Entity;

use GuzzleHttp\Client;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Exception\FileSystemException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem\Directory\WriteInterface;
use Magento\Sales\Model\Order\Shipment\TrackFactory;
use MkMage\FlashShipping\Helper\PrintLabelEmail;
use MkMage\FlashShipping\Helper\Data;
use Magento\Sales\Model\ResourceModel\Order\Shipment\Track\CollectionFactory as TrackCollectionFactory;

class Orders
{

    const API_BASE_URL_PATH = 'carriers/flashshipping/apiurl';
    const MERCHANT_ID = 'carriers/flashshipping/merchantid';
    const MERCHANT_PWD = 'carriers/flashshipping/merchantpassword';//contact the official support staff to obtain test value
    const SUPPORT_EMAIL = 'carriers/flashshipping/supportstaffemail';
    const PRINT_LABEL_DIR = 'FlashPrintLabels';
    /**
     * @var WriteInterface
     */
    protected $newDirectory;

    public function __construct(
        private ScopeConfigInterface   $scopeConfig,
        private FileSystem             $file,
        private TrackFactory           $trackFactory,
        private PrintLabelEmail        $PrintLabelEmail,
        private Data                   $data,
        private TrackCollectionFactory $trackingCollection
    )
    {
        $this->newDirectory = $file->getDirectoryWrite(DirectoryList::getDefaultConfig()['pub']['path']);
    }

    /**
     * Prepare request params for fetching shipping rate.
     * @param array $shippingAddress
     * @param float $weight
     * @return array
     */
    public function prepareRequest(\Magento\Sales\Model\Order\Address $shippingAddress, float $weight): array
    {

        $requiredParams = $this->preparedRequiredParams($weight);
        $destDetail = $this->prepareDestinationDetail($shippingAddress);
        $srcDetail = $this->prepareShipperDetail();
        return $this->buildRequestParam(array_merge($requiredParams, $destDetail, $srcDetail));
    }

    /**
     * @param $weight
     * @return array
     */
    public function preparedRequiredParams(float $weight = null): array
    {


        return [
            'mchId' => $this->scopeConfig->getValue(self::MERCHANT_ID, ScopeInterface::SCOPE_STORE),
            'nonceStr' => time(),
            "outTradeNo" => time(),
            "expressCategory" => "1",
            'warehouseNo' => 'AA0005_001', // required param
            'weight' => (int)($weight * 453.592), // convert lbs to gram
            "articleCategory" => "1",
            "insured" => "0",
            "codEnabled" => "0",
            "codAmount" => "0",
            "remark" => "remark901"
        ];
    }

    /**
     * Get customer shipping address
     * @return string[]
     */
    public function prepareDestinationDetail(object $address): array
    {
        return [
            "dstName" => $address->getFirstname(),
            "dstPhone" => $address->getTelephone(),
            "dstProvinceName" => $address->getRegion(),
            "dstCityName" => $address->getCity(),
            "dstPostalCode" => $address->getPostcode(),
            "dstDetailAddress" => $address->getStreet()[0],
        ];

    }

    public function prepareShipperDetail(): array
    {
        // TODO: Store details will be implemented
        return $this->data->getStoreInformation();
    }

    public function buildRequestParam($data)
    {
        $sign = '';
        ksort($data);
        foreach ($data as $k => $v) {
            if ((($v != null) || $v === 0) && ($k != 'sign')) {
                $sign .= $k . '=' . $v . '&';
            } else {
                unset($data[$k]);
            }
        }
        $sign .= "key=" . $this->scopeConfig->getValue(self::MERCHANT_PWD, ScopeInterface::SCOPE_STORE);

        $data['sign'] = $this->signParam($sign);
        return $data;
    }

    public function signParam(string $str): string
    {
        return strtoupper(hash("sha256", $str));
    }

    public function createOrder(array $input): array
    {
        // TODO: Implement createOrders Flash api.
        $client = new Client();
        // Make the request
        $response = $client->post($this->getBaseUrl() . 'open/v3/orders', [
            'headers' => ['Accept-Language' => 'en'],
            'form_params' => $input
        ]);
        // Get the response body as a string
        $body = $response->getBody()->getContents();

        return json_decode($body, true);
    }

    private function getBaseUrl(): string
    {
        return $this->scopeConfig->getValue(self::API_BASE_URL_PATH, ScopeInterface::SCOPE_STORE);
    }

    public function printLabel(object $shipment, string $pno): string
    {
        $this->createDirectory(self::PRINT_LABEL_DIR);

        $params = $this->buildRequestParam($this->requiredPrintLabelParams());

        $requestStr = '';
        foreach ($params as $k => $v) {
            $requestStr .= $k . "=" . urlencode($v) . '&';
        }

        // downloading print label
        $printLabel = $this->postRequestAndDownload($this->getBaseUrl() . 'open/v1/orders/' . $pno . '/pre_print', $requestStr, self::PRINT_LABEL_DIR . '/');
        // adding tracking detail
        $track = $this->addTrackingDetail($shipment, $pno, $printLabel);
        // sending print label email
        $emailResponse = $this->PrintLabelEmail->sendEmailWithAttachment($this->scopeConfig->getValue(self::SUPPORT_EMAIL, ScopeInterface::SCOPE_STORE), $printLabel, $pno);
        if ($emailResponse) {
            $this->updatePrintLabelSent($track->getId());
        }
        return $printLabel;

    }

    public function createDirectory($path)
    {
        $newDirectory = false;
        try {
            $newDirectory = $this->newDirectory->create($path);
        } catch (FileSystemException $e) {
            throw new LocalizedException(
                __('We can\'t create directory "%1"', $path)
            );
        }

        return $newDirectory;
    }

    public function requiredPrintLabelParams(): array
    {
        return [
            'mchId' => $this->scopeConfig->getValue(self::MERCHANT_ID, ScopeInterface::SCOPE_STORE),
            'nonceStr' => time(),
        ];
    }

    /**
     * @param $url
     * @param $postData
     * @param $saveDir
     * @return false|string|void
     */
    function postRequestAndDownload($url, $postData, $saveDir)
    {

        $curl = curl_init();
        $header[] = "Content-type: application/x-www-form-urlencoded";
        $header[] = "Accept: application/json";
        $header[] = "Accept-Language: en";
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); // SSL certificate
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_HEADER, 1);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, true); // post
        curl_setopt($curl, CURLOPT_POSTFIELDS, $postData); // post data
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        curl_setopt($curl, CURLINFO_HEADER_OUT, true);

        $responseText = curl_exec($curl);
        if (curl_errno($curl)) {
            echo 'Errno' . curl_error($curl);
        }
        curl_close($curl);

        list($headers, $body) = explode("\r\n\r\n", $responseText, 2);
        //1) process header
        $header_arr = array();
        $header_tmp = explode("\n", $headers);
        foreach ($header_tmp as $header_value) {
            $pos = strpos($header_value, ":");
            $k = trim(substr($header_value, 0, $pos));
            $v = trim(substr($header_value, $pos + 1));
            if (!empty($k))
                $header_arr[$k] = $v;
        }
        $file_name = $header_arr['Content-Disposition'];
        $file_type = $header_arr['Content-Type'];
        $file_save_name = substr($file_name, strrpos($file_name, "=") + 1);

        //2) process body
        $file_content = $body;

        $filename = $saveDir . $file_save_name;
        if (is_writable($saveDir)) {

            if (!$handle = fopen($filename, 'w+')) {
                echo "cannot open  $filename \n";
                exit;
            }
            if (fwrite($handle, $file_content) === FALSE) {
                echo "cannot write file  $filename\n";
                exit;
            }

            echo "write $filename success\n";
            fclose($handle);
            return $file_save_name;
        } else {
            echo "file $filename not writable\n";
        }
        return false;
    }

    /**
     * Add Tracking detail
     * @param $shipment
     * @param $pno
     * @param $printLabel
     * @return void
     */
    public function addTrackingDetail($shipment, $pno, $printLabel): object
    {
        try {
            $track = $this->trackFactory->create();
            $track->setNumber($pno);
            $track->setCarrierCode('flashshipping');
            $track->setTitle('Flash Express Shipping');
            $track->setPrintLabel($printLabel);
            $shipment->addTrack($track)->save();
        } catch (NoSuchEntityException $e) {
            //Shipment does not exist
            echo $e->getMessage();
        }

        return $track;
    }

    /**
     * Update print label in track table
     * @param $pno
     * @param $printLabel
     * @return void
     * @throws \Exception
     */
    public function updatePrintLabelSent($trackId): void
    {

        try {
            $track = $this->trackFactory->create()->load($trackId);
            $track->setIsPrintLabelSent(true);
            $track->save();
        } catch (NoSuchEntityException $e) {
            //Track does not exist
            echo $e->getMessage();
        }
    }

    /**
     * @return bool
     */
    public function reTrySendPrintLable(): bool
    {
        try {
            $trackingCollection = $this->trackingCollection->create();
            $trackingCollection->addFieldToSelect('*')
                ->addFieldToFilter('carrier_code', ['eq' => 'flashshipping'])
                ->addFieldToFilter('is_print_label_sent', ['eq' => 0])
                ->addFieldToFilter('print_label', ['neq' => "NULL"])
                ->load();
            foreach ($trackingCollection->getItems() as $item) {
                $emailResponse = $this->PrintLabelEmail->sendEmailWithAttachment($this->scopeConfig->getValue(self::SUPPORT_EMAIL, ScopeInterface::SCOPE_STORE, 1), $item->getPrintLabel(), $item->getNumber());
                if ($emailResponse) {
                    $this->updatePrintLabelSent($item->getId());
                }
            }

        } catch (\Throwable $e) {
            // TODO: log exception here
            return false;
        }
        return true;
    }

}
