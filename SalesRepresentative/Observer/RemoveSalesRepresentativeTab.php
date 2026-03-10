<?php

namespace MkMage\SalesRepresentative\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use \Magento\Backend\Model\Auth\Session;

class RemoveSalesRepresentativeTab implements ObserverInterface
{
    protected $authSession;

    /**
     * @var \MkMage\SalesRepresentative\Helper
     */
    protected $_helper;

    public function __construct(
        Session $authSession,
        \MkMage\SalesRepresentative\Helper\Data $helper,
    ) {
        $this->authSession = $authSession;
        $this->_helper = $helper;
    }

    public function execute(Observer $observer)
    {
        /** @var \Magento\Framework\View\Layout $layout */
        $layout = $observer->getLayout();
        $block = $layout->getBlock('sales_representative_edit_tab_view');
        if ($block) {
            if ($this->getCurrentUser()->getRole()->getRoleName() == 'SalesRep' || !$this->isModuleEnable()) {
                $layout->unsetElement('sales_representative_edit_tab_view');
            }
        }
    }

    public function getCurrentUser()
    {
        return $this->authSession->getUser();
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
}