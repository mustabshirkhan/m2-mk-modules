<?php

namespace MkMage\SalesRepresentative\Block\Role\Tab;

use Magento\Backend\Block\Widget\Form\Generic;

class AdvancedPermissions extends Generic
{
    public function __construct(
        protected \Magento\Backend\Block\Template\Context $context,
        protected \Magento\Framework\Registry             $registry,
        protected \Magento\Framework\Data\FormFactory     $formFactory,
        protected \Magento\Backend\Model\Auth\Session $authSession,
        protected \MkMage\SalesRepresentative\Service\Config\ReadConfig  $readConfig,
        array                                   $data = []
    ) {
        parent::__construct($context, $registry, $formFactory, $data);
    }

    protected function _prepareForm()
    {
        $role = $this->registry->registry('current_role');
        $form = $this->_formFactory->create();

        $fieldSet = $form->addFieldset('advanced_permission_fieldset', ['legend' => __('Advanced Permission')]);
        $fieldSet->addField(
            'allow_access_to_sales',
            'select',
            [
                'name' => 'allow_access_to_sales',
                'label' => __('Allow Access to Sale'),
                'id' => 'allow-access-to-sale',
                'title' => __('Allow Access to Sale'),
                'class' => 'input-select',
                'options' => ['1' => __('Yes'), '0' => __('No')]
            ]
        );

        $fieldSet->addField(
            'allow_custom_price',
            'select',
            [
                'name' => 'allow_custom_price',
                'label' => __('Allow Custom Price'),
                'id' => 'allow-custom-price',
                'title' => __('Allow Custom Price'),
                'class' => 'input-select',
                'options' => ['1' => __('Yes'), '0' => __('No')]
            ]
        );

        $fieldSet->addField(
            'allow_access_to_customer',
            'select',
            [
                'name' => 'allow_access_to_customer',
                'label' => __('Allow Access to Customer'),
                'id' => 'allow-customer',
                'title' => __('Allow Access to Customer'),
                'class' => 'input-select',
                'options' => ['1' => __('Yes'), '0' => __('No')]
            ]
        );

        $form->setValues([
            'allow_access_to_sales' => $this->readConfig->getAllowAccessSalesConfig(),
            'allow_custom_price' => $this->readConfig->getCustomPriceConfig(),
            'allow_access_to_customer' => $this->readConfig->getAllowAccessCustomerConfig(),
        ]);

        $this->setForm($form);
        return parent::_prepareForm();
    }
}
