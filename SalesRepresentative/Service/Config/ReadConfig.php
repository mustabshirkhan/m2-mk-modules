<?php
namespace MkMage\SalesRepresentative\Service\Config;

class ReadConfig
{
    public function __construct(
        protected \Magento\Framework\App\Helper\Context              $context,
        protected \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        protected \MkMage\SalesRepresentative\Helper\Data $dataHelper,
    ) {
    }

    public function getCustomPriceConfig()
    {
        return $this->scopeConfig->getValue($this->dataHelper::CUSTOM_PRICE_PATH);
    }
    public function getAllowAccessSalesConfig()
    {
        return $this->scopeConfig->getValue($this->dataHelper::ALLOW_SALES_ACCESS_PATH, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, 0);
    }
    public function getAllowAccessCustomerConfig()
    {
        return $this->scopeConfig->getValue($this->dataHelper::ALLOW_CUSTOMER_ACCESS_PATH, \Magento\Store\Model\ScopeInterface::SCOPE_STORE, 0);
    }
}
