<?php

namespace MkMage\FlashShipping\Cron;

use MkMage\FlashShipping\Factory\OrdersFactory;
use MkMage\FlashShipping\Logger\Logger as FlashLogger;

/**
 * This cron will check all the track data with is print label sent = 0
 * and then will send  those print label to store staff.
 */
class SendPrintLabelEmailCron
{
    public function __construct(
        private FlashLogger   $logger,
        private OrdersFactory $ordersFactory
    )
    {
        $this->orders = $this->ordersFactory->create();
    }

    public function execute()
    {
        $this->logger->info("Fall back operation for sending print label starts.");
        $this->orders->reTrySendPrintLable(); // flash shipping pickup notification call
        $this->logger->info("Fall back operation ends.");

    }
}
