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

namespace MkMage\SalesRepresentative\Model;

use MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface;
use Magento\Framework\Model\AbstractModel;

class CommissionManager extends AbstractModel implements CommissionManagerInterface
{

    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(\MkMage\SalesRepresentative\Model\ResourceModel\CommissionManager::class);
    }

    /**
     * @inheritDoc
     */
    public function getCommissionmanagerId()
    {
        return $this->getData(self::COMMISSIONMANAGER_ID);
    }

    /**
     * @inheritDoc
     */
    public function setCommissionmanagerId($commissionmanagerId)
    {
        return $this->setData(self::COMMISSIONMANAGER_ID, $commissionmanagerId);
    }

    /**
     * @inheritDoc
     */
    public function getEntityId()
    {
        return $this->getData(self::ENTITY_ID);
    }

    /**
     * @inheritDoc
     */
    public function setEntityId($entityId)
    {
        return $this->setData(self::ENTITY_ID, $entityId);
    }

    /**
     * @inheritDoc
     */
    public function getOrderId()
    {
        return $this->getData(self::ORDER_ID);
    }

    /**
     * @inheritDoc
     */
    public function setOrderId($orderId)
    {
        return $this->setData(self::ORDER_ID, $orderId);
    }

    /**
     * @inheritDoc
     */
    public function getCommissionRate()
    {
        return $this->getData(self::COMMISSION_RATE);
    }

    /**
     * @inheritDoc
     */
    public function setCommissionRate($commissionRate)
    {
        return $this->setData(self::COMMISSION_RATE, $commissionRate);
    }

    /**
     * @inheritDoc
     */
    public function getCommissionAmount()
    {
        return $this->getData(self::COMMISSION_AMOUNT);
    }

    /**
     * @inheritDoc
     */
    public function setCommissionAmount($commissionAmount)
    {
        return $this->setData(self::COMMISSION_AMOUNT, $commissionAmount);
    }

    /**
     * @inheritDoc
     */
    public function getSalesrepId()
    {
        return $this->getData(self::SALESREP_ID);
    }

    /**
     * @inheritDoc
     */
    public function setSalesrepId($salesrepId)
    {
        return $this->setData(self::SALESREP_ID, $salesrepId);
    }

    /**
     * @inheritDoc
     */
    public function getSalesrepName()
    {
        return $this->getData(self::SALESREP_NAME);
    }

    /**
     * @inheritDoc
     */
    public function setSalesrepName($salesrepName)
    {
        return $this->setData(self::SALESREP_NAME, $salesrepName);
    }

    /**
     * @inheritDoc
     */
    public function getPaymentStatus()
    {
        return $this->getData(self::PAYMENT_STATUS);
    }

    /**
     * @inheritDoc
     */
    public function setPaymentStatus($paymentStatus)
    {
        return $this->setData(self::PAYMENT_STATUS, $paymentStatus);
    }
}
