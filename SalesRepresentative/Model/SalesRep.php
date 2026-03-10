<?php

namespace MkMage\SalesRepresentative\Model;

use MkMage\SalesRepresentative\Api\Data\SalesRepInterface\SalesRepInterface;
use Magento\Framework\Model\AbstractModel;

class SalesRep extends AbstractModel implements SalesRepInterface
{

    /**
     * cache tag.
     */
    const CACHE_TAG = 'MkMage_sales_reps';
    /**
     * @var string
     */
    protected $_cacheTag = 'MkMage_sales_reps';
    /**
     * Prefix of model events names.
     *
     * @var string
     */
    protected $_eventPrefix = 'MkMage_sales_reps';
    /**
     * Initialize resource model.
     */
    protected function _construct()
    {
        $this->_init('MkMage\SalesRepresentative\Model\ResourceModel\SalesRep');
    }

    /**
     * Get EntityId.
     *
     * @return int
     */
    public function getEntityId()
    {
        return $this->getData(self::ENTITY_ID);
    }
    /**
     * Set EntityId.
     */
    public function setEntityId($entityId)
    {
        return $this->setData(self::ENTITY_ID, $entityId);
    }

    /**
     * @inheritDoc
     */
    public function getName()
    {
        //
        return $this->getData(self::NAME);
    }

    /**
     * @inheritDoc
     */
    public function setName($name)
    {
        //
        return $this->setData(self::NAME, $name);
    }

    /**
     * @return array|mixed|null
     */
    public function getPhoneNumber()
    {
        //
        return $this->getData(self::PHONE_NUMBER);
    }

    /**
     * @inheritDoc
     */
    public function setPhoneNumber($phoneNumber)
    {
        //
        return $this->setData(self::PHONE_NUMBER, $phoneNumber);
    }

    /**
     * @return array|mixed|null
     */
    public function getStatus()
    {
        return $this->getData(self::STATUS);
    }

    /**
     * @inheritDoc
     */
    public function setStatus($value)
    {
        //
        return $this->setData(self::STATUS, $value);
    }

    /**
     * @return array|mixed|null
     */
    public function getSalesrepEmail()
    {
        //
        return $this->getData(self::SALESREP_EMAIL);
    }

    /**
     * @inheritDoc
     */
    public function setSalesrepEmail($salesRepEmail)
    {
        //
        return $this->setData(self::SALESREP_EMAIL, $salesRepEmail);
    }

    /**
     * @return array|mixed|null
     */
    public function getAdditionalInfo()
    {
        //
        return $this->getData(self::ADDITIONAL_INFO);
    }

    /**
     * @inheritDoc
     */
    public function setAdditionalInfo($additionalInfo)
    {
        //
        return $this->setData(self::ADDITIONAL_INFO, $additionalInfo);
    }
}
