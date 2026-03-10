<?php

namespace MkMage\SalesRepresentative\Model\Plugin\Role;

use MkMage\SalesRepresentative\Service\Config\WriteConfig;
use Magento\Authorization\Model\RulesFactory;
use MkMage\SalesRepresentative\Helper\Data;
use Magento\Framework\App\State;
use Magento\Framework\App\Cache\TypeListInterface;

class Save
{
    /**
     * @param \Magento\Framework\App\ResponseFactory $responseFactory
     * @param \Magento\Framework\UrlInterface $url
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Framework\Data\FormFactory $formFactory
     * @param WriteConfig $writeConfig
     * @param \Magento\Authorization\Model\RoleFactory $roleFactory
     * @param RulesFactory $rulesFactory
     * @param \Magento\Framework\App\Cache\TypeListInterface $cacheTypeList
     * @param \Magento\Framework\App\Cache\Frontend\Pool $cacheFrontendPool
     * @param Data $dataHelper
     * @param State $state
     * @param array $data
     */
    public function __construct(
        private \Magento\Framework\App\ResponseFactory                 $responseFactory,
        private \Magento\Framework\UrlInterface                        $url,
        private \Magento\Backend\Block\Template\Context                $context,
        private \Magento\Framework\Registry                            $registry,
        private \Magento\Framework\Data\FormFactory                    $formFactory,
        private \MkMage\SalesRepresentative\Service\Config\WriteConfig $writeConfig,
        private TypeListInterface                                      $cacheTypeList,
        private \MkMage\SalesRepresentative\Helper\Data                $dataHelper,
        array                                                          $data = []
    ) {
    }

    /**
     * @param \Magento\Authorization\Model\Role $result
     * @return \Magento\Authorization\Model\Role
     */
    public function afterSave(
        \Magento\Authorization\Model\Role $result
    ) {
        if (!count($this->context->getRequest()->getParams())) {
            return $result;
        }
        $customerAccess = $this->context->getRequest()->getParams()['allow_access_to_customer'] ?? '0';
        $salesAccess = $this->context->getRequest()->getParams()['allow_access_to_sales'] ?? '0';
        $customPrice = $this->context->getRequest()->getParams()['allow_custom_price'] ?? '0';

        // set allow custom price config value
        $this->writeConfig->setCustomPriceConfig($customPrice);
        // set allow sales access config value
        $this->writeConfig->setAllowAccessToSalesConfig($salesAccess);
        // set allow customer access config value
        $this->writeConfig->setAllowAccessToCustomerConfig($customerAccess);
        // invalidating config cache for fetching the correct value of above three params.
        $this->cacheTypeList
            ->invalidate(\Magento\Framework\App\Cache\Type\Config::TYPE_IDENTIFIER);

        return $result;
    }
}
