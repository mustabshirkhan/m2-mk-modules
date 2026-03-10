<?php

namespace MkMage\FlashShipping\Factory;

use MkMage\FlashShipping\Entity\Warehouses;
use GuzzleHttp\Psr7\HttpFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;

class WarehousesFactory
{
    public  function __construct(private HttpFactory $httpFactory, private ScopeConfigInterface $scopeConfig){}
    public function create(): Warehouses
    {
        return new Warehouses($this->httpFactory,$this->scopeConfig);
    }

}
