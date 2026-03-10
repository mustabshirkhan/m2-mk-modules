<?php

namespace MkMage\SalesRepresentative\Service\Config;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Storage\WriterInterface;

class WriteConfig
{
    /**
     * Customer price config path
     */
    const CUSTOM_PRICE_PATH = 'MkMage/salesrepresentative/allow_custom_price';
    const ALLOW_SALES_ACCESS_PATH = 'MkMage/salesrepresentative/allow_access_to_sales';
    const ALLOW_CUSTOMER_ACCESS_PATH = 'MkMage/salesrepresentative/allow_access_to_customer';
    public function __construct(
        protected WriterInterface $configWriter
    ) {
    }

    public function setCustomPriceConfig(string $value) : void
    {
        $this->configWriter->save(self::CUSTOM_PRICE_PATH, $value, 'default', 0);
    }
    public function setAllowAccessToSalesConfig(string $value) : void
    {
        $this->configWriter->save(self::ALLOW_SALES_ACCESS_PATH, $value, 'default', 0);
    }
    public function setAllowAccessToCustomerConfig(string $value) : void
    {
        $this->configWriter->save(self::ALLOW_CUSTOMER_ACCESS_PATH, $value, 'default', 0);
    }
}
