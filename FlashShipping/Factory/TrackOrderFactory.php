<?php

namespace MkMage\FlashShipping\Factory;

use MkMage\FlashShipping\Entity\TrackOrder;
use Magento\Framework\App\Config\ScopeConfigInterface;
use MkMage\FlashShipping\Helper\Data;

class TrackOrderFactory
{
    public function __construct(private Data $data)
    {
    }

    public function create(): TrackOrder
    {
        try {
            return new TrackOrder($this->data);
        } catch (\Exception  $e) {
            return $e->getMessage();
        }
    }
}
