<?php

namespace MkMage\SalesRepresentative\Model\Plugin\Order\Restrict;

use Magento\Backend\Model\Auth\Session;
use Magento\Catalog\Block\Product\ProductList\Toolbar;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Message\Manager;
use Magento\Backend\Model\View\Result\RedirectFactory as ResultRedirectFactory;
use MkMage\SalesRepresentative\Helper\Data;

class View
{
    protected readonly ResultRedirectFactory $resultRedirectFactory;
    protected readonly Manager $messageManager;

    public function __construct(
        private readonly Context         $context,
        private readonly Toolbar         $toolbar,
        private readonly RedirectFactory $redirectFactory,
        private readonly Session         $authSession,
        private readonly Data            $dataHelper
    )
    {
        $this->resultRedirectFactory = $context->getResultRedirectFactory();
        $this->messageManager = $context->getMessageManager();
    }

    /**
     * @param \Magento\Sales\Controller\Adminhtml\Order\View $subject
     * @param $result
     * @return \Magento\Backend\Model\View\Result\Redirect|Redirect|mixed
     */

    public function afterExecute(\Magento\Sales\Controller\Adminhtml\Order\View $subject, $result)
    {
        $userObj = $this->authSession->getUser();
        $role = $this->authSession->getUser()->getRole()->getRoleName();
        $orderId = $subject->getRequest()->getParam('order_id');
        // assigned customer group
        if ($role == 'SalesRep') {
            $salesRepOrderIds = $this->dataHelper->getSalesRepAssignedOrders($userObj->getId());
            if (in_array($orderId, $salesRepOrderIds)) {
                return $result;
            }
            $this->messageManager->addNotice('Access Denied');
            $resultRedirect = $this->resultRedirectFactory->create();
            $resultRedirect->setPath('sales/order/index');
            return $resultRedirect;
        }
        return $result;
    }
}
