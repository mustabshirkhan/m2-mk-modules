<?php

namespace MkMage\SalesRepresentative\Controller\Adminhtml\Grid;

use Magento\Backend\App\Action;

class Index extends Action
{

    /**
     * @var \Magento\Framework\View\Result\PageFactory
     */
    protected $_resultPageFactory;
    /**
     * @param \Magento\Backend\App\Action\Context        $context
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->_resultPageFactory = $resultPageFactory;
    }
    /**
     * SalesRep List page.
     *
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->_resultPageFactory->create();
//        $resultPage->setActiveMenu('MkMage_SalesRepresentative::grid_list');
        $resultPage->getConfig()->getTitle()->prepend(__('SalesRepresentative List'));
        return $resultPage;
    }
    /**
     * Check SalesRep List Permission.
     *
     * @return bool
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('MkMage_SalesRepresentative::grid_list');
    }
}
