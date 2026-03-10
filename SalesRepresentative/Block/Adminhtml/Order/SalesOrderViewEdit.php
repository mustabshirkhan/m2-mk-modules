<?php
/**
 * MkMage_SalesRepresentative extension
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the MIT License
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/mit-license.php
 *
 * @category MkMage
 * @package MkMage_SalesRepresentative
 * @copyright Copyright (c) 2023-24
 * @license http://opensource.org/licenses/mit-license.php MIT License
 */
/**
 * Sales Representative Sales Order View Edit
 *
 * @category MkMage
 * @package MkMage_SalesRepresentative
 */

namespace MkMage\SalesRepresentative\Block\Adminhtml\Order;
 
use MkMage\SalesRepresentative\Model\CommissionManager\Source\PaymentStatus;
use \Magento\Backend\Block\Template;
use \Magento\Backend\Block\Template\Context;
use \Magento\User\Model\ResourceModel\User\CollectionFactory;
use \Magento\Backend\Model\Auth\Session;

class SalesOrderViewEdit extends Template
{
    protected $order;
    protected $authSession;

    /**
     * @var PaymentStatus
     */
    protected $paymentStatus;

    protected $_userCollectionFactory;

     /**
     * @var \MkMage\SalesRepresentative\Helper
     */
    protected $_helper;

    public function __construct(
        Context $context,
        \Magento\Sales\Api\Data\OrderInterface $order,
        CollectionFactory $userCollectionFactory,
        \MkMage\SalesRepresentative\Model\CommissionManager\Source\PaymentStatus $paymentStatus,
        Session $authSession,
        \MkMage\SalesRepresentative\Helper\Data $helper,
        array $data = []
    ) {
        $this->order = $order;
        $this->paymentStatus = $paymentStatus;
        $this->_userCollectionFactory = $userCollectionFactory;
        $this->authSession = $authSession;
        $this->_helper = $helper;
        parent::__construct($context, $data);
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

    public function getOrderId()
    {
        $orderId = $this->getRequest()->getParam('order_id');
        return $orderId;
    }

    public function getAssignedSalesRep()
    {
        $order = $this->getOrder();
        return $order->getSalesRepresentativeId();
    }

    /**
     * Get Order
     * @return \Magento\Sales\Api\Data\OrderInterface
     */
    public function getOrder()
    {
        return $this->order->load($this->getOrderId());
    }

    /**
     * @return array
     */
    public function getSalesRepCollection()
    {
        $collection = $this->_userCollectionFactory->create();
        return $collection;
    }

    /**
     * Payment Options
     * @return array|array[]
     */
    public function getPaymentStatusOptions()
    {
        return $this->paymentStatus->toOptionArray();
    }

    public function getCurrentUser()
    {
        return $this->authSession->getUser();
    }

    public function showSalesRepColumn() {
        if ($this->getCurrentUser()->getRole()->getRoleName() == 'SalesRep') {
            return false;
        }
        return true;
    }
}
