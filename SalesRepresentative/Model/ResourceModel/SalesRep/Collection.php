<?php

namespace MkMage\SalesRepresentative\Model\ResourceModel\SalesRep;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'entity_id';
    /**
     * Define resource model.
     */
    protected function _construct()
    {
        $this->_init('MkMage\SalesRepresentative\Model\SalesRep', 'MkMage\SalesRepresentative\Model\ResourceModel\SalesRep');
    }
}
