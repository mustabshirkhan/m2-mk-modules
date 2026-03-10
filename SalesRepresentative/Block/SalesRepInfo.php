<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace MkMage\SalesRepresentative\Block;

use MkMage\SalesRepresentative\Model\SalesRepFactory;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;
use Magento\Store\Model\StoreManagerInterface;

class SalesRepInfo extends \Magento\Framework\View\Element\Template
{
    /**
     * @var Registry
     */
    private Registry $_coreRegistry;

    /**
     * @var \MkMage\SalesRepresentative\Helper
     */
    protected $_helper;

    public function __construct(
        Template\Context $context,
        Registry         $registry,
        protected SalesRepFactory $salesRepFactory,
        \MkMage\SalesRepresentative\Helper\Data $helper,
        StoreManagerInterface $storeManager,
        array            $data = []
    )
    {
        $this->_coreRegistry = $registry;
        $this->salesRepFactory = $salesRepFactory;
        $this->_helper = $helper;
        $this->_storeManager = $storeManager;
        parent::__construct($context, $data);
    }

    public function getSalesRepInfo(): \MkMage\SalesRepresentative\Model\SalesRep|bool
    {
        $salesRepId =  $this->getOrder()->getSalesRepresentativeId() ?? $this->getOrder()->getSalesRepresentativeId();
        if($salesRepId) {
            return $this->salesRepFactory->create()->load($salesRepId, 'user_id');
        }
        return false;
    }
    /**
     * Retrieve current order model instance
     *
     * @return \Magento\Sales\Model\Order
     */
    public function getOrder(): \Magento\Sales\Model\Order
    {
        return $this->_coreRegistry->registry('current_order');
    }

    /**
     * Check if module enable from admin
     *
     * @return bool
     */
    public function isModuleEnable()
    {
        return $this->_helper->isEnable();
    }

    /**
     * @throws NoSuchEntityException
     */
    public function getMediaUrl($path): string

    {

        return $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . $path;

    }
}
