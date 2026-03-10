<?php

namespace MkMage\FlashShipping\Block;

use Magento\Framework\Stdlib\DateTime\DateTimeFormatterInterface;
use Magento\Shipping\Block\Tracking\Popup;
use MkMage\FlashShipping\Service\FlashApiService as FlashApi;

class TrackOrder extends Popup
{


    public function __construct(

        private \Magento\Framework\View\Element\Template\Context $context,
        private \Magento\Framework\Registry                      $registry,
        DateTimeFormatterInterface                               $dateTimeFormatter,
        private FlashApi                                         $flashApi
    )
    {
        parent::__construct($context, $registry, $dateTimeFormatter);
    }


    public function getFlashTrackingDetails(string $pno): array
    {
        return $this->flashApi->trackOrder($pno);
    }
}
