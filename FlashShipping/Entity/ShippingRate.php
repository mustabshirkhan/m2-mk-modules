<?php

namespace MkMage\FlashShipping\Entity;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Filesystem\Directory\WriteInterface;
use Magento\Store\Model\ScopeInterface;
use MkMage\FlashShipping\Helper\Data;

class ShippingRate
{
    const API_BASE_URL_PATH = 'carriers/flashshipping/apiurl';
    const MERCHANT_ID = 'carriers/flashshipping/merchantid';
    const MERCHANT_PWD = 'carriers/flashshipping/merchantpassword';//contact the official support staff to obtain test value

    /**
     * @var WriteInterface
     */

    public function __construct(private ScopeConfigInterface $scopeConfig, private Data $data)
    {

    }

    public function estimateRate(array $input): array
    {
        $client = new Client();
        // Make the request
        $response = $client->post($this->data->getBaseUrl() . '/open/v1/orders/estimate_rate', [
            'headers' => ['Accept-Language' => 'en'],
            'form_params' => $input
        ]);
        // Get the response body as a string
        $body = $response->getBody()->getContents();
        return json_decode($body, true);
    }

    /**
     * Prepare request params for fetching shipping rate.
     * @param array $shippingAddress
     * @param float $weight
     * @return array
     */
    public function prepareRequest(array $shippingAddress, float $weight): array
    {
        $requiredParams = $this->preparedRequiredParams($weight);
        $destDetail = $this->prepareDestinationDetail($shippingAddress);
        $srcDetail = $this->prepareShipperDetail();
        return $this->data->buildRequestParam(array_merge($requiredParams, $destDetail, $srcDetail));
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
            'outTradeNo' => '#1536749552628#',
            'weight' => (int)abs($weight)
        ];
    }

    /**
     * Get customer shipping address
     * @return string[]
     */
    public function prepareDestinationDetail(array $address): array
    {
        return [
            'dstProvinceName' => $address['region'],
            'dstCityName' => $address['city'],
            'dstPostalCode' => $address['postcode'],
        ];
    }

    /**
     * @return string[]
     */
    public function prepareShipperDetail(): array
    {
        // TODO: Store details will be implemented
        return $this->data->getStoreInformation();
    }

    private function getBaseUrl(): string
    {
        return $this->scopeConfig->getValue(self::API_BASE_URL_PATH, ScopeInterface::SCOPE_STORE);
    }


}
