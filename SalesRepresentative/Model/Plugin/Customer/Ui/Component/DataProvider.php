<?php

namespace MkMage\SalesRepresentative\Model\Plugin\Customer\Ui\Component;

use Closure;
use Magento\AdminAdobeIms\Model\User;
use Magento\Backend\Model\Auth\Session;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Indexer\IndexerInterfaceFactory;
use Magento\Customer\Model\CustomerFactory;

class DataProvider
{
    public function __construct(
        private ScopeConfigInterface    $scopeConfig,
        private IndexerInterfaceFactory $indexerFactory,
        private Session                 $authSession,
        private CustomerFactory         $customerFactory
    )
    {
    }

    public function aroundGetData(\Magento\Customer\Ui\Component\DataProvider $subject, Closure $proceed)
    {
        $result = $proceed();
        $userObj = $this->authSession->getUser();
        $role = $userObj->getRole()->getRoleName();

        // fetch all customer having the sales rep is equal to loggedin sales rep.
        $customerIds = $this->customerFactory
            ->create()
            ->getCollection()
            ->addAttributeToFilter("sales_representative_id", $userObj->getId())
            ->getAllIds();

        $assignedSalesReps = json_decode($this->scopeConfig->getValue('salesrepresentative/general/assign_sales_rep', ScopeInterface::SCOPE_STORE, 0), true);

        if ($role != 'SalesRep') {
            return $result;
        }
        $filteredResult = $this->prepareCustomerGrid($result, $assignedSalesReps, $customerIds, $userObj);

        $result['items'] = $filteredResult;
        $result['totalRecords'] = count($filteredResult);
        return $result;
    }

    /**
     * @param array $result
     * @param array $assignedSalesReps
     * @param array $customerIds
     * @param User $userObj
     * @return array
     */
    public function prepareCustomerGrid(array $result, array $assignedSalesReps, array $customerIds, User $userObj): array
    {
        $salesRepKey = '';
        foreach ($assignedSalesReps as $key => $val) {
            if ($val['sales_representative'] == $userObj->getId()) {
                $salesRepKey = $key;
            }
        }

        // Modify the $result array to include only specific customers based on your criteria
        $filteredResult = [];
        foreach ($result['items'] as &$item) {
            // if there is no customer group assign to sales rep and direct individual customer assigned.
            if (!$salesRepKey && !empty($customerIds)) {
                if (in_array($item['entity_id'], $customerIds)) {
                    $filteredResult[] = $item;
                }
            } else if ($salesRepKey && empty($customerIds)) {
                // if there is customer group assigned to sales rep but no individual customer assigned.
                if (in_array($assignedSalesReps[$salesRepKey]['customer_group'], $item['group_id'])) {
                    $filteredResult[] = $item;
                }
            } else if (!empty($customerIds) && $salesRepKey) {
                // if both are assigned to sales rep.
                if (in_array($item['entity_id'], $customerIds) || in_array($assignedSalesReps[$salesRepKey]['customer_group'], $item['group_id'])) {
                    $filteredResult[] = $item;
                }
            }
        }
        return $filteredResult;
    }
}
