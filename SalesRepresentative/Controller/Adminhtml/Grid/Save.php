<?php

namespace MkMage\SalesRepresentative\Controller\Adminhtml\Grid;

class Save extends \Magento\Backend\App\Action
{
    /**
     * @var \MkMage\SalesRepresentative\Model\SalesRepFactory
     */
    var $salesRepFactory;
    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \MkMage\SalesRepresentative\Model\SalesRepFactory $salesRepFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \MkMage\SalesRepresentative\Model\salesRepFactory $salesRepFactory
    ) {
        parent::__construct($context);
        $this->salesRepFactory = $salesRepFactory;
    }
    /**
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        if (!$data) {
            $this->_redirect('salesrepresentative/grid/add');
            return;
        }
        try {
            $rowData = $this->salesRepFactory->create();
            $rowData->setData($data);
            if (isset($data['id'])) {
                $rowData->setEntityId($data['id']);
            }
            $rowData->save();
            $this->messageManager->addSuccess(__('Sales rep has been successfully saved.'));
        } catch (\Exception $e) {
            $this->messageManager->addError(__($e->getMessage()));
        }
        $this->_redirect('salesrepresentative/grid/index');
    }
    /**
     * @return bool
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('MkMage_SalesRepresentative::save');
    }
}
