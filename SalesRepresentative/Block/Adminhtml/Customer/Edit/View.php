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
 * Sales Representative Customer Edit Tab View
 *
 * @category MkMage
 * @package MkMage_SalesRepresentative
 */

namespace MkMage\SalesRepresentative\Block\Adminhtml\Customer\Edit;

use Magento\Backend\Block\Widget\Form\Generic;
use Magento\Customer\Controller\RegistryConstants;

class View extends Generic implements \Magento\Ui\Component\Layout\Tabs\TabInterface
{

    /**
     * @var \Magento\Store\Model\System\Store
     */
    protected $_systemStore;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry;

    /**
     * @var \Magento\User\Model\ResourceModel\User\CollectionFactory
     */
    protected $_userCollectionFactory;

     /**
     * @var \MkMage\SalesRepresentative\Helper
     */
    protected $_helper;
    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Framework\Data\FormFactory $formFactory
     * @param \Magento\Store\Model\System\Store $systemStore
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Data\FormFactory $formFactory,
        \Magento\Store\Model\System\Store $systemStore,
        \Magento\User\Model\ResourceModel\User\CollectionFactory $userCollectionFactory,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepositoryInterface,
        \MkMage\SalesRepresentative\Helper\Data $helper,
        array $data = []
    ) {
        $this->_coreRegistry = $registry;
        $this->_systemStore = $systemStore;
        $this->_userCollectionFactory = $userCollectionFactory;
        $this->_customerRepositoryInterface = $customerRepositoryInterface;
        $this->_helper = $helper;
        parent::__construct($context, $registry, $formFactory, $data);
    }
    /**
     * @return string|null
     */
    public function getCustomerId()
    {
        return $this->_coreRegistry->registry(RegistryConstants::CURRENT_CUSTOMER_ID);
    }
    /**
     * @return \Magento\Framework\Phrase
     */
    public function getTabLabel()
    {
        return __('Sales Representative');
    }
    /**
     * @return \Magento\Framework\Phrase
     */
    public function getTabTitle()
    {
        return __('Sales Representative');
    }
    /**
     * @return bool
     */
    public function canShowTab()
    {
        if ($this->getCustomerId() && $this->isModuleEnable()) {
            return true;
        }
        return false;
    }
    /**
     * @return bool
     */
    public function isHidden()
    {
        if ($this->getCustomerId()) {
            return false;
        }
        return true;
    }
    /**
     * Tab class getter
     *
     * @return string
     */
    public function getTabClass()
    {
        return '';
    }
    /**
     * Return URL link to Tab content
     *
     * @return string
     */
    public function getTabUrl()
    {
        return '';
    }
    /**
     * Tab should be loaded trough Ajax call
     *
     * @return bool
     */
    public function isAjaxLoaded()
    {
        return false;
    }

    /**
     * Check if module enable from admin
     *
     * @return bool
     */
    public function isModuleEnable()
    {
        return $this->_helper->isEnable();
    }

    public function initForm()
    {
        if (!$this->canShowTab()) {
            return $this;
        }
        /**@var \Magento\Framework\Data\Form $form */
        $form = $this->_formFactory->create();
        $form->setHtmlIdPrefix('myform_');

        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Fields Information')]);
        $fieldset->addField(
            'sales_representative',
            'select',
            [
                'name' => 'sales_representative',
                'data-form-part' => $this->getData('target_form'),
                'label' => __('Appointed Sales Representative'),
                'title' => __('Appointed Sales Representative'),
                'required' => false,
                'value' => $this->getSalesRepresentative(),
                'values' => $this->getSalesRepresentativeOptions(),
            ]
        );
        $this->setForm($form);
        return $this;
    }

    /**
     * @return string
     */
    protected function _toHtml()
    {
        if ($this->canShowTab()) {
            $this->initForm();
            return parent::_toHtml();
        } else {
            return '';
        }
    }

    /**
     * @return array
     */
    public function getSalesRepCollection()
    {
        $collection = $this->_userCollectionFactory->create();
        return $collection;
    }

    public function getSalesRepresentativeOptions()
    {
        if (!$this->canShowTab()) {
            return $this;
        }
        $salesRepCollection = $this->getSalesRepCollection();
        $result[] = ['value' => '', 'label' => "Not Assigned"];

        foreach ($salesRepCollection as $salesRepData) {
            if ($salesRepData->getRole()->getRoleName() == 'SalesRep') {
                $result[] = ['value' => $salesRepData->getUserId() , 'label' => $salesRepData->getFirstName() . " " . $salesRepData->getLastName()];
            }
        }

        return $result;
    }

    /**
     * @return string
     */
    public function getSalesRepresentative()
    {
        if ($this->getCustomerId()) {
            $salesRepId = "";
            $customer = $this->_customerRepositoryInterface->getById($this->getCustomerId());
            $customerSalesRepData = (array) $customer->getCustomAttribute('sales_representative_id');
            $customerSalesRepData = array_reduce($customerSalesRepData, 'array_merge', []);
            if (isset($customerSalesRepData) && $customerSalesRepData) {
                $salesRepId = $customerSalesRepData['value'] ?? "";
            }
            return $salesRepId;
        }
    }
}
