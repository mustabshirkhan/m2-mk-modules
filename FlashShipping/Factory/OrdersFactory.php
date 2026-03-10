<?php

namespace MkMage\FlashShipping\Factory;

use MkMage\FlashShipping\Entity\Orders;
use GuzzleHttp\Psr7\HttpFactory;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Sales\Api\Data\ShipmentTrackInterfaceFactory;
use Magento\Sales\Api\ShipmentRepositoryInterface;
use Magento\Sales\Model\Order\Shipment\TrackFactory;
use MkMage\FlashShipping\Helper\PrintLabelEmail;
use Magento\Sales\Model\ResourceModel\Order\Shipment\Track\CollectionFactory as TrackCollectionFactory;

class OrdersFactory
{
    public function __construct(private ScopeConfigInterface $scopeConfig, private FileSystem $file, private TrackFactory $shipmentFactory, private PrintLabelEmail $PrintLabelEmail, private \MkMage\FlashShipping\Helper\Data $data, private TrackCollectionFactory $trackCollectionFactory)
    {
    }

    public function create(): Orders
    {
        try {
            return new Orders($this->scopeConfig, $this->file, $this->shipmentFactory, $this->PrintLabelEmail, $this->data, $this->trackCollectionFactory);
        } catch (\Exception  $e) {
            return $e->getMessage();
        }
    }
}
