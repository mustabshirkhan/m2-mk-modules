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

namespace MkMage\SalesRepresentative\Api\Data;

interface CommissionManagerSearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get CommissionManager list.
     * @return \MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface[]
     */
    public function getItems();

    /**
     * Set entity_id list.
     * @param \MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
