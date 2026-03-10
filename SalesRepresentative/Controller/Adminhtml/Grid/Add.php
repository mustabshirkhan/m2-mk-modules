<?php

namespace MkMage\SalesRepresentative\Controller\Adminhtml\Grid;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;

class Add extends Action
{
    /**
     * @var \Magento\Framework\Registry
     */
    private $coreRegistry;
    /**
     * @var \MkMage\SalesRepresentative\Model\SalesRepFactory
     */
    private $salesRepFactory;
    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Registry $coreRegistry,
     * @param \MkMage\SalesRepresentative\Model\salesRepFactory $salesRepFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry,
        \MkMage\SalesRepresentative\Model\salesRepFactory $salesRepFactory
    ) {
        parent::__construct($context);
        $this->coreRegistry = $coreRegistry;
        $this->salesRepFactory = $salesRepFactory;
    }
    /**
     * Mapped SalesRep List page.
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function execute()
    {
        $rowId = (int) $this->getRequest()->getParam('id');
        $rowData = $this->salesRepFactory->create();
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        if ($rowId) {
            $rowData = $rowData->load($rowId);
            $rowTitle = $rowData->getTitle();
            if (!$rowData->getEntityId()) {
                $this->messageManager->addError(__('Sales rep no longer exist.'));
                $this->_redirect('salesrepresentative/grid/add');
                return;
            }
        }
        $this->coreRegistry->register('row_data', $rowData);
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $title = $rowId ? __('Edit Sales Rep ').$rowTitle : __('Add Sales Rep');
        $resultPage->getConfig()->getTitle()->prepend($title);
        return $resultPage;
    }
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('MkMage_SalesRepresentative::add_row');
    }
}
