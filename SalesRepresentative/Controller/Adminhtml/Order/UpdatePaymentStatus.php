<?php

namespace MkMage\SalesRepresentative\Controller\Adminhtml\Order;

use MkMage\SalesRepresentative\Model\CommissionManagerFactory as CommissionManager;
use MkMage\SalesRepresentative\Model\ResourceModel\CommissionManager\CollectionFactory as CommissionManagerCollection;
use MkMage\SalesRepresentative\Model\ResourceModel\SalesRep\CollectionFactory as SalesRepCollection;

class UpdatePaymentStatus extends \Magento\Framework\App\Action\Action
{
    protected $order;
    private $logger;

    /**
     * @var CommissionManagerCollection
     */
    protected $commissionManagerCollection;

    /**
     * @var CommissionManager
     */
    protected $commissionManager;

    /**
     * @var SalesRepCollection
     */
    protected $salesRepCollectionFactory;

    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Sales\Api\Data\OrderInterface $order,
        SalesRepCollection $salesRepCollectionFactory,
        CommissionManager $commissionManager,
        CommissionManagerCollection $commissionManagerCollection
    ) {
        $this->order = $order;
        $this->commissionManager = $commissionManager;
        $this->salesRepCollectionFactory = $salesRepCollectionFactory;
        $this->commissionManagerCollection = $commissionManagerCollection;
        parent::__construct($context);
    }
    public function execute()
    {
        $postData = $this->getRequest()->getPostValue();
        try {
            if ($postData && isset($postData['paymentStatus'])) {
                $order = $this->order->load($postData['orderId']);
                $addCommission = $this->updateCommission($order, $postData);
                //$order->save();
            }
        } catch (\Exception $e) {
            $this->messageManager->addError(__('Something went wrong. Please try again.' . $e->getMessage()));
        }
    }

    public function updateCommission($order, $postData)
    {
        $orderId = $order->getId();
        $paymentStatus = trim($postData['paymentStatus']);
        $salesRepId = $order->getSalesRepresentativeId();
        if ($salesRepId) {
            $salesRep = $this->salesRepCollectionFactory->create()
                ->addFieldToFilter('user_id', $salesRepId)
                ->getFirstItem();

            $rate = $salesRep->getCommissionRate();

            if ($rate) {
                $commissionModel = $this->commissionManagerCollection->create()
                    ->addFieldToFilter('order_id', $orderId)
                    ->getFirstItem();

                $subTotal = $order->getSubTotal();
                $commissionAmount = round(($rate * $subTotal) / 100, 2);

                if ($commissionModel->getId()) {
                    $commissionModel
                        ->setCommissionRate($rate)
                        ->setCommissionAmount($commissionAmount)
                        ->setSalesRepresentativeId($salesRepId)
                        ->setPaymentStatus($paymentStatus)
                        ->save();
                } else {
                    $commissionAdd = $this->commissionManager->create();
                    $commissionAdd
                        ->setOrderId($orderId)
                        ->setCommissionRate($rate)
                        ->setCommissionAmount($commissionAmount)
                        ->setSalesRepresentativeId($salesRepId)
                        ->setPaymentStatus($paymentStatus)
                        ->save();
                }

                $order->setData('commission_rate', $rate);
                $order->setData('commission_amount', $commissionAmount);
                $order->setData('payment_status', $paymentStatus);

                $order->save();
            }
        }
    }
}
