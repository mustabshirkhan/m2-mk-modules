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

namespace MkMage\SalesRepresentative\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface CommissionManagerRepositoryInterface
{

    /**
     * Save CommissionManager
     * @param \MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface $commissionManager
     * @return \MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface $commissionManager
    );

    /**
     * Retrieve CommissionManager
     * @param string $commissionmanagerId
     * @return \MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($commissionmanagerId);

    /**
     * Retrieve CommissionManager matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \MkMage\SalesRepresentative\Api\Data\CommissionManagerSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete CommissionManager
     * @param \MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface $commissionManager
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface $commissionManager
    );

    /**
     * Delete CommissionManager by ID
     * @param string $commissionmanagerId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($commissionmanagerId);
}
