<?php

namespace MkMage\FlashShipping\Service;

use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use MkMage\FlashShipping\Factory\OrdersFactory;
use MkMage\FlashShipping\Factory\ShippingRateFactory;
use MkMage\FlashShipping\Factory\TrackOrderFactory;
use Psr\Log\LoggerInterface;

class FlashApiService
{
    public function __construct(
        private HttpFactory         $httpFactory,
        private OrdersFactory       $ordersFactory,
        private ShippingRateFactory $shippingRateFactory,
        private TrackOrderFactory   $trackOrderFactory,
        private LoggerInterface     $logger
    )
    {
    }

    public function createOrder(object $order): array
    {
        $flashExpressOrderFactoryObj = $this->ordersFactory->create();
        $params = $flashExpressOrderFactoryObj->prepareRequest($order->getShippingAddress(), (float)$order->getWeight());
        $this->logger->info('Flash Express Create Order Request:' . json_encode($params));
        $response = $flashExpressOrderFactoryObj->createOrder($params);
        $this->logger->info('Flash Express Create Order Response:' . json_encode($response));
        return $response;
    }

    public function printLabel(object $shipment, string $pno): string
    {
        try {
            $flashExpressOrderFactoryObj = $this->ordersFactory->create();
            $response = $flashExpressOrderFactoryObj->printLabel($shipment, $pno);
            $this->logger->info('Print Label Response:' . json_encode($response));
        } catch (\Exception $e) {
            $this->logger->info('Print Label exception' . $e->getMessage());
            $response = $e->getMessage();
        }
        return $response;
    }

    public function trackOrder(string $pno): array
    {
        $flashTrackOrderObj = $this->trackOrderFactory->create();
        $this->logger->info('Flash Express Track order Starts');
        $response = $flashTrackOrderObj->trackOrder($pno);
        $this->logger->info('Flash Express Ends: ' . json_encode($response));
        return $response; //  convert cents to bhat
    }

    public function estimateRate(array $shippingAddress, float $weight): array
    {
        $flashExpressShippingRateObj = $this->shippingRateFactory->create();
        $params = $flashExpressShippingRateObj->prepareRequest($shippingAddress, $weight);
        $this->logger->info('Flash Express Shipping Rate Request:' . json_encode($params));
        $response = $flashExpressShippingRateObj->estimateRate($params);
        $this->logger->info('Flash Express Shipping Rate Response:' . json_encode($response));
        return $response; //  convert cents to bhat
    }
}
