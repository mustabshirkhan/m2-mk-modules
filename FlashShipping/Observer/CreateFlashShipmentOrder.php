<?php

namespace MkMage\FlashShipping\Observer;

use MkMage\FlashShipping\Service\FlashApiService;
use Magento\Framework\Event\Observer;
use Psr\Log\LoggerInterface;

class CreateFlashShipmentOrder implements \Magento\Framework\Event\ObserverInterface
{
    public function __construct(
        protected LoggerInterface $logger,
        protected FlashApiService $flashApiService
    )
    {

    }

    /**
     * @inheritDoc
     */
    public function execute(Observer $observer)
    {
        $shipment = $observer->getEvent()->getShipment();
        /** @var \Magento\Sales\Model\Order $order */
        $order = $shipment->getOrder();
        try {
            // check if tracking information already exists.
            if($shipment->getTracksCollection()->getItems()){
                throw new \Exception('Tracking information already exists');
            }

            $this->logger->info('Shipment Order Id: ' . $order->getId());
            $flashOrderResponse = $this->flashApiService->createOrder($order);
            $this->logger->info('Shipment Order Flash: ' . json_encode($flashOrderResponse));
            $this->logger->info('Flash Shipping PNO: ' . json_encode($flashOrderResponse["data"]["pno"]));
            $this->logger->info(' Flash Print Label Starts: ');
            $flashPrintLabelResponse = $this->flashApiService->printLabel($shipment, $flashOrderResponse['data']['pno']);
            
            $this->logger->info(' Flash Print Label Response: : '.$flashPrintLabelResponse);
            $this->logger->info(' Flash Print Label ends');

        } catch (\Exception $e) {
            $this->logger->debug('Exception from observer:'. $e->getMessage());
        }
        // TODO: Implement execute() method.
    }
}
