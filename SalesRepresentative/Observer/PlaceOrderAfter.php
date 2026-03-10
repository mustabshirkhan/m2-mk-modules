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

class PlaceOrderAfter implements ObserverInterface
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
     * @param Data $helper
     */
    public function __construct(
        LoggerInterface $logger,
        SalesRepCollection $salesRepCollectionFactory,
        Data $helper
    ) {
        $this->logger = $logger;
        $this->salesRepCollectionFactory = $salesRepCollectionFactory;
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
                // Get Associated Sales Representative w.r.t current customer
                $salesRepId = $this->_helper->getSalesRepByCustomerId($order->getCustomerId());

                if ($salesRepId) {
                    $order->setSalesRepresentativeId($salesRepId);
                    $order->save();
                }
            }
        } catch (\Exception $e) {
            $this->logger->info($e->getMessage());
        }
    }
}
