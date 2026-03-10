<?php

namespace MkMage\FlashShipping\Factory;

use MkMage\FlashShipping\Entity\ShippingRate;
use GuzzleHttp\Psr7\HttpFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use MkMage\FlashShipping\Helper\Data;

class ShippingRateFactory
{
    public function __construct(
        private ScopeConfigInterface $scopeConfig,
        private Data                 $data
    )
    {
    }

    public function create(): ShippingRate
    {
        try {
            return new ShippingRate($this->scopeConfig, $this->data);
        } catch (\Exception  $e) {
            return $e->getMessage();
        }
    }
}
