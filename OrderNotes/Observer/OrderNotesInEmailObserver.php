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

class OrderNotesInEmailObserver implements ObserverInterface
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
            $transport = $observer->getTransport();
            $quoteId = $transport->getOrder()->getQuoteId();
            $quote = $this->quoteFactory->create()->load($quoteId);
            $this->logger->info("My Order Notes in email: " .$quote->getOrderNotes());
            $transport['order_notes'] = $quote->getOrderNotes();
            return $transport;
        } catch (Exception $e) {
            $this->logger->debug($e->getMessage());
        }
    }
}
