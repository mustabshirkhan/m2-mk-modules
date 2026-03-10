<?php

namespace MkMage\OrderNotes\Plugin;

use Magento\Sales\Api\Data\OrderExtensionFactory;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\OrderManagementInterface;

class OrderManagement
{
    public function __construct(
        private OrderExtensionFactory $orderExtensionFactory
    )
    {
    }

    /**
     * @param OrderManagementInterface $subject
     * @param OrderInterface $order
     *
     * @return OrderInterface[]
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforePlace(
        OrderManagementInterface $subject,
        OrderInterface           $order
    ): array
    {
        $quoteId = $order->getQuoteId();
        if ($quoteId) {
            // your logic
            $extensionAttributes = $order->getExtensionAttributes();
            $orderExtension = $extensionAttributes ? $extensionAttributes : $this->_orderExtensionFactory->create();

            $comment = null;
            $orderExtension->setOrderNotes($comment);

            $order->setExtensionAttributes($orderExtension);
        }
        return [$order];
    }


}
