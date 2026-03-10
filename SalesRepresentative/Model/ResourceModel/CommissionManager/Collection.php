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

namespace MkMage\SalesRepresentative\Model\ResourceModel\CommissionManager;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{

    /**
     * @inheritDoc
     */
    protected $_idFieldName = 'entity_id';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(
            \MkMage\SalesRepresentative\Model\CommissionManager::class,
            \MkMage\SalesRepresentative\Model\ResourceModel\CommissionManager::class
        );
    }
}
