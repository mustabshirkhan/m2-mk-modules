<?php

namespace MkMage\OrderNotes\Observer;

use Magento\Catalog\Model\ProductFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Model\QuoteFactory;
use Magento\Sales\Model\OrderFactory;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

class OrderNotesObserver implements ObserverInterface
{
    public function __construct(
        protected LoggerInterface       $logger,
        protected OrderFactory          $orderFactory,
        protected ProductFactory        $productFactory,
        protected ResourceConnection    $resourceConnection,
        protected StoreManagerInterface $storeManager,
        private PaymentInterface        $paymentMethod,
        private QuoteFactory            $quoteFactory

    )
    {

    }

    public function execute(Observer $observer)
    {
        try {
            $order = $observer->getOrder();
            $this->logger->info('Order Id: ' . $order->getId());
            $quote = $this->quoteFactory->create()->load($order->getQuoteId());
//            $extensionAttributes = $this->paymentMethod->getExtensionAttributes();
            $orderObj = $this->orderFactory->create()->load($order->getId());
            $orderObj->setOrderNotes($quote->getOrderNotes());
            $this->logger->info("My Order Notes: " . $quote->getOrderNotes());
            $orderObj->save();
        } catch (Exception $e) {
            $this->logger->debug($e->getMessage());
        }
    }
}
