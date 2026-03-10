<?php

namespace MkMage\SalesRepresentative\Helper;

use Magento\Authorization\Model\Role;
use Magento\Authorization\Model\RulesFactory;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Sales\Model\OrderFactory;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Customer\Model\CustomerFactory;

class Data extends AbstractHelper
{

    const CUSTOM_PRICE_PATH = 'MkMage/salesrepresentative/allow_custom_price';
    const ALLOW_SALES_ACCESS_PATH = 'MkMage/salesrepresentative/allow_access_to_sales';
    const ALLOW_CUSTOMER_ACCESS_PATH = 'MkMage/salesrepresentative/allow_access_to_customer';
    const SALES_REP_TO_CUSTOMER_GROUP = 'salesrepresentative/general/assign_sales_rep';
    const SALES_REP_MODULE_STATUS = 'salesrepresentative/general/enabled';

    /**
     * @param Context $context
     * @param RulesFactory $rulesFactory
     * @param CustomerRepositoryInterface $customerRepository
     */
    public function __construct(
        protected Context                     $context,
        protected RulesFactory                $rulesFactory,
        protected CustomerRepositoryInterface $customerRepository,
        protected Json                        $json,
        protected CustomerFactory             $customerFactory,
        protected OrderFactory                $orderFactory
    )
    {
        parent::__construct($context);
    }

    /**
     * @param Role $role
     * @param RulesFactory $rulesFactory
     * @param array $resources
     * @return void
     */
    public function assignPermissions(
        Role  $role,
        array $resources
    ): void
    {
        $role->getResource()->addCommitCallback(function () use ($role, $resources) {
            $rule = $this->rulesFactory->create();
            $rule->setRoleId($role->getId());
            $rule->setResources($resources);
            $rule->saveRel();
        });
    }

    /**
     * @param string $customerAccess
     * @param string $salesAccess
     * @return string[]
     */
    public function _prepareResources(
        string $customerAccess,
        string $salesAccess
    ): array
    {
        $result = match (true) {
            $customerAccess == "1" && $salesAccess == "1" => array_merge(
                $this->defaultResources(),
                $this->getCustomerResources(),
                $this->getSalesResources()
            ),
            $customerAccess == "0" && $salesAccess == "1" => array_merge(
                $this->defaultResources(),
                $this->getSalesResources()
            ),
            $customerAccess == "1" && $salesAccess == "0" => array_merge(
                $this->defaultResources(),
                $this->getCustomerResources()
            ),
            $customerAccess == "0" && $salesAccess == "0" => array_merge(
                $this->defaultResources()
            ),
            default => [
                'Magento_Backend::admin',
            ]
        };

        return $result;
    }

    /**
     * @return string[]
     */
    public function defaultResources(): array
    {
        return [
            'Magento_Backend::admin',
            'Magento_Backend::dashboard',
        ];
    }

    /**
     * @return string[]
     */
    public function getCustomerResources(): array
    {
        return [
            'Magento_Customer::customer',
            'Magento_Customer::manage',
            'Magento_Customer::actions',
            'Magento_Customer::delete',
            'Magento_Customer::reset_password',
            'Magento_Customer::invalidate_tokens',
            'Magento_Customer::online',
            'Magento_Customer::group',
            'Magento_LoginAsCustomer::allow_shopping_assistance',
            'Magento_LoginAsCustomer::login',
        ];
    }

    /**
     * @return string[]
     */
    public function getSalesResources(): array
    {
        return [
            'Magento_Backend::admin',
            'Magento_Backend::dashboard',
            'Magento_Sales::sales',
            'Magento_Sales::sales_operation',
            'Magento_Sales::sales_order',
            'Magento_Sales::sales_invoice',
            'Magento_Sales::shipment',
            'Magento_Sales::sales_creditmemo',
            'Magento_Sales::transaction',
            'Magento_Sales::actions',
            'Magento_Sales::create',
            'Magento_Sales::actions_view',
            'Magento_Sales::email',
            'Magento_Sales::reorder',
            'Magento_Sales::actions_edit',
            'Magento_Sales::cancel',
            'Magento_Sales::review_payment',
            'Magento_Sales::capture',
            'Magento_Sales::invoice',
            'Magento_Sales::creditmemo',
            'Magento_Sales::hold',
            'Magento_Sales::unhold',
            'Magento_Sales::ship',
            'Magento_Sales::comment',
            'Magento_Sales::emails',
        ];
    }

    /**
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function getSalesRepByCustomerId($customerId)
    {
        $customerObject = $this->customerRepository->getById($customerId);
        // Check if any sales rep associated with the customer
        if ($customerObject->getCustomAttribute('sales_representative_id')) {
            return $customerObject->getCustomAttribute('sales_representative_id')->getValue();
        }
        // Get Sales RepId from admin configuration w.r.t current customer group
        $salesRepToCustomerMapping = $this->scopeConfig->getValue(self::SALES_REP_TO_CUSTOMER_GROUP, ScopeInterface::SCOPE_STORE);

        $salesRepToCustomerData = $this->json->unserialize($salesRepToCustomerMapping);
        $customerGroupId = $customerObject->getGroupId();

        foreach ($salesRepToCustomerData as $salesRep) {
            if ($customerGroupId === $salesRep['customer_group']) {
                return $salesRep['sales_representative'];
            }
        }
        return false;
    }

    public function isEnable()
    {
        return $this->scopeConfig->getValue(self::SALES_REP_MODULE_STATUS, ScopeInterface::SCOPE_STORE);
    }

    /**
     * @param int $salesRepUserId
     * @return array
     */
    public function getSalesRepAssignedOrders(int $salesRepUserId): array
    {
        $order = $this->orderFactory->create();
        $customerIds = $this->getSalesRepAssignedCustomers($salesRepUserId);
        // fetch individual assigned customer
        return $order
            ->getCollection()
            ->addFieldToFilter(['customer_id', 'sales_representative_id'], [['in' => $customerIds], ['eq' => $salesRepUserId]])
            ->getAllIds();
    }

    /**
     * @param int $salesRepUserId
     * @return array
     */
    public function getSalesRepAssignedCustomers(int $salesRepUserId): array
    {
        $salesRepKey = '';
        $groupCustomerIds = [];

        $assignedSalesReps = json_decode($this->scopeConfig->getValue('salesrepresentative/general/assign_sales_rep', ScopeInterface::SCOPE_STORE, 0), true);
        foreach ($assignedSalesReps as $key => $val) {
            if ($val['sales_representative'] == $salesRepUserId) {
                $salesRepKey = $key;
            }
        }
        $customer = $this->customerFactory->create();

        // fetch individual assigned customer
        $individualCustomerIds = $customer
            ->getCollection()
            ->addAttributeToFilter("sales_representative_id", $salesRepUserId)
            ->getAllIds();

        // fetch group wise customer
        if ($salesRepKey) {
            $groupCustomerIds = $customer
                ->getCollection()
                ->addFieldToFilter('group_id', $assignedSalesReps[$salesRepKey]['customer_group'])
                ->getAllIds();
        }

        //sales rep assign customer ids
        $salesRepCustomerIds = array_merge($groupCustomerIds, $individualCustomerIds);
        return $salesRepCustomerIds;
    }
}
