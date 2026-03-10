<?php

namespace MkMage\SalesRepresentative\Controller\Adminhtml\Order;

class AssignSalesRep extends \Magento\Framework\App\Action\Action
{
    protected $order;
    private $logger;

    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Sales\Api\Data\OrderInterface $order
    ) {
        $this->order = $order;
        parent::__construct($context);
    }
    public function execute()
    {
        $postData = $this->getRequest()->getPostValue();
        try {
            if ($postData && isset($postData['salesRep'])) {
                $order = $this->order->load($postData['orderId']);
                $order->setSalesRepresentativeId($postData['salesRep']);
                $order->save();
            }
        } catch (\Exception $e) {
            $this->messageManager->addError(__('Something went wrong. Please try again.'));
        }
    }
}
