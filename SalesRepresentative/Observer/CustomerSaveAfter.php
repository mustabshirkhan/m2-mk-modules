<?php
/**
 * MkMage_SalesRepresentative extension
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the MIT License
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/mit-license.php
 *
 * @category MkMage
 * @package MkMage_SalesRepresentative
 * @copyright Copyright (c) 2023-24
 * @license http://opensource.org/licenses/mit-license.php MIT License
 */

/**
 * Sales Representative CustomerSaveAfter
 *
 * @category MkMage
 * @package MkMage_SalesRepresentative
 */

namespace MkMage\SalesRepresentative\Observer;

use Exception;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use MkMage\SalesRepresentative\Helper\Data;
use Magento\Framework\ObjectManagerInterface;
use Magento\Framework\View\Element\Context;

class CustomerSaveAfter implements ObserverInterface
{
    protected $_request;
    protected $_layout;
    protected $_objectManager = null;
    protected $_customerRepositoryInterface;
    protected $request;
    protected $_helper;

    /**
     * @param ObjectManagerInterface $objectManager
     */
    public function __construct(
        Context           $context,
        ObjectManagerInterface         $objectManager,
        CustomerRepositoryInterface $customerRepositoryInterface,
        RequestInterface           $request,
        Data                                              $helper
    )
    {
        $this->_layout = $context->getLayout();
        $this->_request = $context->getRequest();
        $this->_objectManager = $objectManager;
        $this->_customerRepositoryInterface = $customerRepositoryInterface;
        $this->request = $request;
        $this->_helper = $helper;
    }

    /**
     * @param EventObserver $observer
     * @return void
     * @throws LocalizedException
     */
    public function execute(EventObserver $observer)
    {
        if ($this->_helper->isEnable()) {
            $customerFormData = $this->request->getParams();
            if ($customerFormData && isset($customerFormData['sales_representative'])) {
                try {
                    $customer = $observer->getEvent()->getCustomer();
                    $customer->setCustomAttribute('sales_representative_id', $customerFormData['sales_representative']);
                    $this->_customerRepositoryInterface->save($customer);
                } catch (Exception $e) {
                    throw new LocalizedException(__("Something went wrong while saving the sales representative"));
                }
            }
        }
        return $this;
    }
}
