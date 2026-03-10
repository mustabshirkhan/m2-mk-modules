<?php

namespace MkMage\FlashShipping\Entity;

use MkMage\FlashShipping\Helper\Data;
use GuzzleHttp\Client;
use Magento\Sales\Model\ResourceModel\Order\Shipment\Track\CollectionFactory as TrackCollectionFactory;
use Magento\Sales\Model\Order\Shipment\TrackFactory;
use Psr\Log\LoggerInterface;
use MkMage\FlashShipping\Logger\Logger as FlashShippingLogger;

class Notify
{
    public function __construct(
        private Data                   $data,
        private TrackCollectionFactory $trackCollectionFactory,
        private TrackFactory           $trackFactory,
        private LoggerInterface        $logger,
        private FlashShippingLogger    $flashLogger

    )
    {

    }

    /**
     * @return Data
     */
    public function pickupCall()
    {
        try {
            $this->flashLogger->info("Pickup Request: " . json_encode($this->prepareRequest()));
            $client = new Client();
            // Make the request
            $response = $client->post($this->data->getBaseUrl() . 'open/v1/notify', [
                'headers' => ['Accept-Language' => 'en'],
                'form_params' => $this->prepareRequest()
            ]);
            // Get the response body as a string
            $body = $response->getBody()->getContents();
            $this->flashLogger->info("Pickup Response: " . $body);
            $response = json_decode($body, true);

            if (isset($response['data']['ticketPickupId'])) {
                $this->updateTicketPickupId(
                    $response['data']['ticketPickupId'],
                    $this->getShipmentTrackingData()['allTrackIds']
                );
                $this->flashLogger->debug("Ticket Pickup id " . $response['data']['ticketPickupId']);
            }
            return $response;

        } catch (\Throwable $e) {
            $this->flashLogger->info($e->getMessage());
        }
    }

    /**
     * @return array
     */
    public function prepareRequest(): array|string
    {
        return $this->data->buildRequestParam(
            array_merge($this->getShipperInfo(),
                $this->data->getCredentials(),
                ['estimateParcelNumber' => $this->getShipmentTrackingData()['estimateParcelNumber']])
        );
    }

    /**
     * @return array
     */
    public function getShipperInfo(): array
    {
        return $this->data->getStoreInformation();
    }

    /**
     * @return array
     */
    public function getShipmentTrackingData(): array
    {
        $trackingCollection = $this->trackCollectionFactory->create();
        $trackingCollection->addFieldToSelect('*')
            ->addFieldToFilter('carrier_code', ['eq' => 'flashshipping'])
            ->addFieldToFilter('is_pickup_notified', ['eq' => 0])
            ->addFieldToFilter('is_print_label_sent', ['eq' => 1])
            ->addFieldToFilter('flash_ticket_pickup_id', ['null' => true])
            ->load();
        return [
            "estimateParcelNumber" => $trackingCollection->count(),
            'allTrackIds' => $trackingCollection->getAllIds()
        ];
    }

    /**
     * @param string $pickupId
     * @param array $trackIds
     * @return bool
     */
    public function updateTicketPickupId(string $pickupId, array $trackIds): bool
    {
        try {
            foreach ($trackIds as $id) {
                $track = $this->trackFactory->create()->load($id);
                $track->setFlashTicketPickupId($pickupId);
                $track->setIsPickupNotified(1);
                $track->save();
            }
        } catch (\Exception $e) {
            $this->flashLogger->debug($e->getMessage());
            return false;
        }
        return true;
    }

}
