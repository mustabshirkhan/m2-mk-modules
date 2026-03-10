<?php

namespace MkMage\SalesRepresentative\Model\Plugin\Customer\Restrict;

use Magento\Backend\Model\Auth\Session;
use Magento\Catalog\Block\Product\ProductList\Toolbar;
use Magento\Customer\Controller\Adminhtml\Index\Edit;
use Magento\Customer\Model\CustomerFactory;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Message\Manager;
use Magento\Store\Model\ScopeInterface;
use Magento\Backend\Model\View\Result\RedirectFactory as ResultRedirectFactory;
use MkMage\SalesRepresentative\Helper\Data;

class EditView
{
    protected readonly ResultRedirectFactory $resultRedirectFactory;
    protected readonly Manager $messageManager;

    public function __construct(
        private Context              $context,
        private Toolbar              $toolbar,
        private RedirectFactory      $redirectFactory,
        private Session              $authSession,
        private ScopeConfigInterface $scopeConfig,
        private CustomerFactory      $customerFactory,
        private Data                 $dataHelper
    )
    {
        $this->resultRedirectFactory = $context->getResultRedirectFactory();
        $this->messageManager = $context->getMessageManager();
    }


    public function afterExecute(Edit $subject, $result)
    {
        $userObj = $this->authSession->getUser();
        $role = $userObj->getRole()->getRoleName();
        $customerId = $subject->getRequest()->getParam('id');

        // assigned customer group
        $salesRepCustomerIds = $this->dataHelper->getSalesRepAssignedCustomers($userObj->getId());
        if ($role == 'SalesRep') {
            if (in_array($customerId, $salesRepCustomerIds)) {
                return $result;
            }
            $this->messageManager->addNotice('Access Denied');
            $resultRedirect = $this->resultRedirectFactory->create();
            $resultRedirect->setPath('customer/*/index');
            return $resultRedirect;
        }
        return $result;
    }


}
