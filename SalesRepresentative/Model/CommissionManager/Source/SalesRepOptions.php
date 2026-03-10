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

use Magento\User\Model\ResourceModel\User\CollectionFactory;

/**
 * Attribute Set Options
 */
class SalesRepOptions implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * @var CollectionFactory
     */
    protected $_userCollectionFactory;

    public function __construct(
        CollectionFactory $userCollectionFactory
    ) {
        $this->_userCollectionFactory = $userCollectionFactory;
    }

    /**
     * Get SalesRep collection
     * @return array
     */
    public function getSalesRepCollection()
    {
        $collection = $this->_userCollectionFactory->create();
        return $collection;
    }

    /**
     * Get Sales Rep Options
     * @inheritDoc
     */
    public function toOptionArray()
    {
        $options = [];
        $salesRepCollection = $this->getSalesRepCollection();
        foreach ($salesRepCollection as $salesRepData) {
            $options[] = ['value' => $salesRepData->getUserId(), 'label' => __($salesRepData->getFirstName() . " " . $salesRepData->getLastName())];
        }
        return $options;
    }
}
