<?php

namespace MkMage\FlashShipping\Helper;

use Magento\Store\Model\ScopeInterface;
use Magento\Directory\Model\ResourceModel\Region\Collection as RegionCollection;
use MkMage\FlashShipping\Logger\Logger as FlashLogger;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{

    const API_BASE_URL_PATH = 'carriers/flashshipping/apiurl';
    const MERCHANT_ID = 'carriers/flashshipping/merchantid';
    const MERCHANT_PWD = 'carriers/flashshipping/merchantpassword';
    const STORE_NAME = 'general/store_information/name';
    const STORE_PHONE = 'general/store_information/phone';
    const STORE_COUNTRY_ID = 'general/store_information/country_id';
    const STORE_REGION_ID = 'general/store_information/region_id';
    const STORE_POSTCODE = 'general/store_information/postcode';
    const STORE_CITY = 'general/store_information/city';
    const STORE_ADDRESS = 'general/store_information/street_line1';
    const CENT_VALUE = 'carriers/flashshipping/centsvalue';
    const PRINT_LABEL_DIR = 'FlashPrintLabels';

    public function __construct(
        protected \Magento\Framework\ObjectManagerInterface  $objectManager,
        protected \Magento\Framework\App\Helper\Context      $context,
        protected \Magento\Payment\Helper\Data               $paymentData,
        protected \Magento\Store\Model\StoreManagerInterface $storeManager,
        private RegionCollection                             $regionCollection,
        private FlashLogger                                  $flashLogger,

    )
    {
        $this->_scopeConfig = $context->getScopeConfig();
        parent::__construct($context);

    }

    /**
     * Get Store information from config
     */
    public function getStoreInformation(): array
    {
        return [
            "srcName" => $this->_scopeConfig->getValue(self::STORE_NAME, ScopeInterface::SCOPE_STORE, $this->storeManager->getStore()->getStoreId()),
            "srcPhone" => $this->_scopeConfig->getValue(self::STORE_PHONE, ScopeInterface::SCOPE_STORE, $this->storeManager->getStore()->getStoreId()),
            "srcProvinceName" => $this->getRegionName($this->_scopeConfig->getValue(self::STORE_REGION_ID, ScopeInterface::SCOPE_STORE, $this->storeManager->getStore()->getStoreId())),
            "srcCityName" => $this->_scopeConfig->getValue(self::STORE_CITY, ScopeInterface::SCOPE_STORE, $this->storeManager->getStore()->getStoreId()),
            "srcPostalCode" => $this->_scopeConfig->getValue(self::STORE_POSTCODE, ScopeInterface::SCOPE_STORE, $this->storeManager->getStore()->getStoreId()),
            "srcDetailAddress" => $this->_scopeConfig->getValue(self::STORE_ADDRESS, ScopeInterface::SCOPE_STORE, $this->storeManager->getStore()->getStoreId()),
        ];

    }

    public function getRegionName(int|null $regionId): string|null
    {
        $region = $this->regionCollection->getItemById($regionId);
        return $region?->getName();
    }

    public function getCredentials(): array
    {
        $this->flashLogger->info("Store" . $this->storeManager->getStore()->getStoreId());
        return [
            'mchId' => $this->_scopeConfig->getValue(self::MERCHANT_ID, ScopeInterface::SCOPE_STORE, 1),
            'nonceStr' => time()
        ];
    }

    /**
     * @param array $data_arr
     * @param bool $stringResponse
     * @return array|string
     */
    public function buildRequestParam(array $data_arr, bool $stringResponse = false)
    {
        $sign = '';
        ksort($data_arr);
        foreach ($data_arr as $k => $v) {
            if ((($v != null) || $v === 0) && ($k != 'sign')) {
                $sign .= $k . '=' . $v . '&';
            } else {
                unset($data_arr[$k]);
            }
        }
        $sign .= "key=" . $this->_scopeConfig->getValue(self::MERCHANT_PWD, ScopeInterface::SCOPE_STORE, 1);

        $data_arr['sign'] = $this->signParam($sign);
        $requestStr = '';

        if ($stringResponse) {
            foreach ($data_arr as $k => $v) {
                $requestStr .= $k . "=" . urlencode($v) . '&';
            }
            $this->flashLogger->info("Logger Request : " . $requestStr);
            $response = substr($requestStr, 0, -1);
            $this->flashLogger->info("Logger Request2 : " . $response);
            return $response;
        }
        return $data_arr;
    }

    /**
     * @param string $str
     * @return string
     */
    public function signParam(string $str): string
    {
        return strtoupper(hash("sha256", $str));
    }

    /**
     * @return string
     */
    public function getBaseUrl(): string
    {
        return $this->_scopeConfig->getValue(self::API_BASE_URL_PATH, ScopeInterface::SCOPE_STORE, $this->storeManager->getStore()->getStoreId());
    }
}
