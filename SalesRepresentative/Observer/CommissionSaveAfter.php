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
 * Sales Representative CustomerSaveAfter
 *
 * @category MkMage
 * @package MkMage_SalesRepresentative
 */

namespace MkMage\SalesRepresentative\Observer;

use MkMage\SalesRepresentative\Helper\Data;
use MkMage\SalesRepresentative\Model\ResourceModel\CommissionManager\CollectionFactory as CommissionManagerCollection;
use MkMage\SalesRepresentative\Model\CommissionManagerFactory as CommissionManager;
use MkMage\SalesRepresentative\Model\ResourceModel\SalesRep\CollectionFactory as SalesRepCollection;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Psr\Log\LoggerInterface;

class CommissionSaveAfter implements ObserverInterface
{
    /**
     * @var LoggerInterface
     */
    protected LoggerInterface $logger;

    /**
     * @var SalesRepCollection
     */
    protected SalesRepCollection $salesRepCollectionFactory;

    /**
     * @var CommissionManagerCollection
     */
    protected CommissionManagerCollection $commissionManagerCollection;

    /**
     * @var CommissionManager
     */
    protected CommissionManager $commissionManager;

    /**
     * @var Data
     */
    private Data $_helper;


    /**
     * @param LoggerInterface $logger
     * @param SalesRepCollection $salesRepCollectionFactory
     * @param CommissionManager $commissionManager
     * @param CommissionManagerCollection $commissionManagerCollection
     * @param Data $helper
     */
    public function __construct(
        LoggerInterface $logger,
        SalesRepCollection $salesRepCollectionFactory,
        CommissionManager $commissionManager,
        CommissionManagerCollection $commissionManagerCollection,
        Data $helper
    ) {
        $this->logger = $logger;
        $this->salesRepCollectionFactory = $salesRepCollectionFactory;
        $this->commissionManagerCollection = $commissionManagerCollection;
        $this->commissionManager = $commissionManager;
        $this->_helper = $helper;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        try {
            if($this->_helper->isEnable()) {
                $order = $observer->getEvent()->getOrder();
                $orderId = $order->getId();
                // Get Associated Sales Representative w.r.t current customer
                $salesRepId = $this->_helper->getSalesRepByCustomerId($order->getCustomerId());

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
                                ->setPaymentStatus('unpaid')
                                ->save();
                        } else {
                            $commissionAdd = $this->commissionManager->create();
                            $commissionAdd
                                ->setOrderId($orderId)
                                ->setCommissionRate($rate)
                                ->setCommissionAmount($commissionAmount)
                                ->setSalesRepresentativeId($salesRepId)
                                ->setPaymentStatus('unpaid')
                                ->save();
                        }

                        $order->setData('commission_rate', $rate);
                        $order->setData('commission_amount', $commissionAmount);
                        $order->save();
                    }
                }
            }
        } catch (\Exception $e) {
            $this->logger->info($e->getMessage());
        }
    }
}
