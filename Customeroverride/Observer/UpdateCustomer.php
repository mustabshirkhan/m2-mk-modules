<?php

namespace MkMage\Customeroverride\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Psr\Log\LoggerInterface;

class UpdateCustomer implements ObserverInterface
{

    /**
     * @var LoggerInterface
     */
    private $logger;

    public function __construct(
        LoggerInterface $logger
    ) {
        $this->logger = $logger;
    }

    public function execute(Observer $observer)
    {
        $customer = $observer->getCustomerAddress()->getCustomer();
        /**
         * @var $customer \Magento\Customer\Model\Customer\Interceptor
         */
        if ($customer) {
            $customerData = $customer->getData();
            $customerData['updated_at'] = time();
            $customer->setData($customerData);
            $customer->save();
        }
    }
}
