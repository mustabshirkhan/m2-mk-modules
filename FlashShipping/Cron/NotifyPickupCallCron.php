<?php

namespace MkMage\FlashShipping\Cron;

use Psr\Log\LoggerInterface;
use MkMage\FlashShipping\Entity\Notify;
use MkMage\FlashShipping\Logger\Logger as FlashLogger;

class NotifyPickupCallCron
{
    public function __construct(
        private FlashLogger $logger,
        private Notify      $notify
    )
    {

    }


    public function execute()
    {
        $this->logger->info("Flash Pickup Call Notification call start.");
        $this->notify->pickupCall(); // flash shipping pickup notification call
        $this->logger->info("Flash Pickup Call Notification call ends.");

    }
}
