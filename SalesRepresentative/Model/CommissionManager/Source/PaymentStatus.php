<?php
/**
 * MkMage
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this extension to newer
 * version in the future.
 *
 * @category   MkMage
 * @package    SalesRepresentative
 * @copyright  Copyright (c) 2023 MkMage (https://www.MkMage.com/)
 */
declare(strict_types=1);

namespace MkMage\SalesRepresentative\Model\CommissionManager\Source;

/**
 * Attribute Set Options
 */
class PaymentStatus implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray()
    {
        return [
            ['value' => 'unpaid', 'label' => __('Un Paid')],
            ['value' => 'paid', 'label' => __('Paid')],
            ['value' => 'cancelled', 'label' => __('Cancelled')]
        ];
    }
}
