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

interface CommissionManagerInterface
{

    const ORDER_ID = 'order_id';
    const ENTITY_ID = 'entity_id';
    const COMMISSIONMANAGER_ID = 'entity_id';
    const SALESREP_NAME = 'salesrep_name';
    const COMMISSION_RATE = 'commission_rate';
    const SALESREP_ID = 'salesrep_id';
    const PAYMENT_STATUS = 'payment_status';
    const COMMISSION_AMOUNT = 'commission_amount';

    /**
     * Get entity_id
     * @return string|null
     */
    public function getCommissionmanagerId();

    /**
     * Set entity_id
     * @param string $commissionmanagerId
     * @return \MkMage\SalesRepresentative\CommissionManager\Api\Data\CommissionManagerInterface
     */
    public function setCommissionmanagerId($commissionmanagerId);

    /**
     * Get entity_id
     * @return string|null
     */
    public function getEntityId();

    /**
     * Set entity_id
     * @param string $entityId
     * @return \MkMage\SalesRepresentative\CommissionManager\Api\Data\CommissionManagerInterface
     */
    public function setEntityId($entityId);

    /**
     * Get order_id
     * @return string|null
     */
    public function getOrderId();

    /**
     * Set order_id
     * @param string $orderId
     * @return \MkMage\SalesRepresentative\CommissionManager\Api\Data\CommissionManagerInterface
     */
    public function setOrderId($orderId);

    /**
     * Get commission_rate
     * @return string|null
     */
    public function getCommissionRate();

    /**
     * Set commission_rate
     * @param string $commissionRate
     * @return \MkMage\SalesRepresentative\CommissionManager\Api\Data\CommissionManagerInterface
     */
    public function setCommissionRate($commissionRate);

    /**
     * Get commission_amount
     * @return string|null
     */
    public function getCommissionAmount();

    /**
     * Set commission_amount
     * @param string $commissionAmount
     * @return \MkMage\SalesRepresentative\CommissionManager\Api\Data\CommissionManagerInterface
     */
    public function setCommissionAmount($commissionAmount);

    /**
     * Get salesrep_id
     * @return string|null
     */
    public function getSalesrepId();

    /**
     * Set salesrep_id
     * @param string $salesrepId
     * @return \MkMage\SalesRepresentative\CommissionManager\Api\Data\CommissionManagerInterface
     */
    public function setSalesrepId($salesrepId);

    /**
     * Get salesrep_name
     * @return string|null
     */
    public function getSalesrepName();

    /**
     * Set salesrep_name
     * @param string $salesrepName
     * @return \MkMage\SalesRepresentative\CommissionManager\Api\Data\CommissionManagerInterface
     */
    public function setSalesrepName($salesrepName);

    /**
     * Get payment_status
     * @return string|null
     */
    public function getPaymentStatus();

    /**
     * Set payment_status
     * @param string $paymentStatus
     * @return \MkMage\SalesRepresentative\CommissionManager\Api\Data\CommissionManagerInterface
     */
    public function setPaymentStatus($paymentStatus);
}
