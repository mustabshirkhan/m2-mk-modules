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

use MkMage\SalesRepresentative\Api\CommissionManagerRepositoryInterface;
use MkMage\SalesRepresentative\Api\Data\CommissionManagerInterface;
use MkMage\SalesRepresentative\Api\Data\CommissionManagerInterfaceFactory;
use MkMage\SalesRepresentative\Api\Data\CommissionManagerSearchResultsInterfaceFactory;
use MkMage\SalesRepresentative\Model\ResourceModel\CommissionManager as ResourceCommissionManager;
use MkMage\SalesRepresentative\Model\ResourceModel\CommissionManager\CollectionFactory as CommissionManagerCollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class CommissionManagerRepository implements CommissionManagerRepositoryInterface
{

    /**
     * @var CollectionProcessorInterface
     */
    protected $collectionProcessor;

    /**
     * @var ResourceCommissionManager
     */
    protected $resource;

    /**
     * @var CommissionManager
     */
    protected $searchResultsFactory;

    /**
     * @var CommissionManagerCollectionFactory
     */
    protected $commissionManagerCollectionFactory;

    /**
     * @var CommissionManagerInterfaceFactory
     */
    protected $commissionManagerFactory;


    /**
     * @param ResourceCommissionManager $resource
     * @param CommissionManagerInterfaceFactory $commissionManagerFactory
     * @param CommissionManagerCollectionFactory $commissionManagerCollectionFactory
     * @param CommissionManagerSearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ResourceCommissionManager $resource,
        CommissionManagerInterfaceFactory $commissionManagerFactory,
        CommissionManagerCollectionFactory $commissionManagerCollectionFactory,
        CommissionManagerSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->commissionManagerFactory = $commissionManagerFactory;
        $this->commissionManagerCollectionFactory = $commissionManagerCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function save(
        CommissionManagerInterface $commissionManager
    ) {
        try {
            $this->resource->save($commissionManager);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the commissionManager: %1',
                $exception->getMessage()
            ));
        }
        return $commissionManager;
    }

    /**
     * @inheritDoc
     */
    public function get($commissionManagerId)
    {
        $commissionManager = $this->commissionManagerFactory->create();
        $this->resource->load($commissionManager, $commissionManagerId);
        if (!$commissionManager->getId()) {
            throw new NoSuchEntityException(__('CommissionManager with id "%1" does not exist.', $commissionManagerId));
        }
        return $commissionManager;
    }

    /**
     * @inheritDoc
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->commissionManagerCollectionFactory->create();
        
        $this->collectionProcessor->process($criteria, $collection);
        
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($criteria);
        
        $items = [];
        foreach ($collection as $model) {
            $items[] = $model;
        }
        
        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(
        CommissionManagerInterface $commissionManager
    ) {
        try {
            $commissionManagerModel = $this->commissionManagerFactory->create();
            $this->resource->load($commissionManagerModel, $commissionManager->getCommissionmanagerId());
            $this->resource->delete($commissionManagerModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the CommissionManager: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($commissionManagerId)
    {
        return $this->delete($this->get($commissionManagerId));
    }
}
