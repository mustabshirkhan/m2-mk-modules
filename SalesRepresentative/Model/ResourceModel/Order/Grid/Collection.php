<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace MkMage\SalesRepresentative\Model\ResourceModel\Order\Grid;

use MkMage\SalesRepresentative\Helper\Data;
use Magento\Authorization\Model\Role;
use Magento\Authorization\Model\UserContextInterface;
use Magento\Backend\Model\Auth\Session;
use Magento\Customer\Model\CustomerFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Data\Collection\Db\FetchStrategyInterface as FetchStrategy;
use Magento\Framework\Data\Collection\EntityFactoryInterface as EntityFactory;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;
use Magento\Sales\Model\ResourceModel\Order;
use Magento\Store\Model\ScopeInterface;
use Psr\Log\LoggerInterface as Logger;

/**
 * Order grid collection
 */
class Collection extends SearchResult
{
    /**
     * @var TimezoneInterface
     */
    private $timeZone;

    /**
     * Initialize dependencies.
     *
     * @param EntityFactory $entityFactory
     * @param Logger $logger
     * @param FetchStrategy $fetchStrategy
     * @param EventManager $eventManager
     * @param string $mainTable
     * @param string $resourceModel
     * @param TimezoneInterface|null $timeZone
     */
    public function __construct(
        EntityFactory                $entityFactory,
        private Session              $authSession,
        private UserContextInterface $userContext,
        private ScopeConfigInterface $scopeConfig,
        Logger                       $logger,
        FetchStrategy                $fetchStrategy,
        EventManager                 $eventManager,
        private readonly Data        $dataHelper,
        private CustomerFactory      $customerFactory,

                                     $mainTable = 'sales_order_grid',
                                     $resourceModel = Order::class,
        TimezoneInterface            $timeZone = null


    )
    {
        parent::__construct($entityFactory, $logger, $fetchStrategy, $eventManager, $mainTable, $resourceModel);
        $this->timeZone = $timeZone ?: ObjectManager::getInstance()
            ->get(TimezoneInterface::class);
    }

    public function _beforeLoad()
    {
        $role = $this->authSession->getUser()->getRole();
        parent::_beforeLoad();
        if ($role->getRoleName() == 'SalesRep') {
            $customers = $this->dataHelper->getSalesRepAssignedCustomers($this->authSession->getUser()->getId());
            $this->addFieldToFilter(['customer_id', 'sales_representative_id'], [['in' => $customers], ['eq' => $this->authSession->getUser()->getId()]]);
        }
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function addFieldToFilter($field, $condition = null)
    {
        if ($field === 'created_at') {
            if (is_array($condition)) {
                foreach ($condition as $key => $value) {
                    $condition[$key] = $this->timeZone->convertConfigTimeToUtc($value);
                }
            }
        }

        return parent::addFieldToFilter($field, $condition);
    }

    /**
     * @inheritdoc
     */
    protected function _initSelect()
    {
        parent::_initSelect();

        $tableDescription = $this->getConnection()->describeTable($this->getMainTable());
        foreach ($tableDescription as $columnInfo) {
            $this->addFilterToMap($columnInfo['COLUMN_NAME'], 'main_table.' . $columnInfo['COLUMN_NAME']);
        }

        return $this;
    }

}
