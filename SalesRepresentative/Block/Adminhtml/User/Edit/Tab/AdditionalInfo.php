<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace MkMage\SalesRepresentative\Block\Adminhtml\User\Edit\Tab;

use MkMage\SalesRepresentative\Helper;
use MkMage\SalesRepresentative\Helper\Data;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Form\Generic;
use Magento\Backend\Block\Widget\Tab\TabInterface;
use MkMage\SalesRepresentative\Model\SalesRepFactory;
use Magento\Backend\Model\Auth\Session;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\Registry;
use MkMage\SalesRepresentative\Block\Adminhtml\Form\Renderer\Image;

class AdditionalInfo extends Generic
{
    /**
     * @var Helper
     */
    protected $_helper;

    public function __construct(
        protected Context         $context,
        protected Registry        $registry,
        protected FormFactory     $formFactory,
        protected Session         $authSession,
        protected SalesRepFactory $salesRepFactory,
        Data                      $helper,
        array                     $data = []
    )
    {
        parent::__construct($context, $registry, $formFactory, $data);
        $this->_helper = $helper;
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

    protected function _prepareForm()
    {
        $model = $this->_coreRegistry->registry('permissions_user');
        $form = $this->_formFactory->create();
        $salesRep = $this->salesRepFactory->create()->load($model->getUserId(), 'user_id');

        $fieldSet = $form->addFieldset('additional_info_fieldset', ['legend' => __('Additional Information')]);
        if ($this->authSession->getUser()->getId() != $model->getUserId()) {
            $fieldSet->addField(
                'status',
                'select',
                [
                    'name' => 'status',
                    'label' => __('User Status'),
                    'id' => 'status',
                    'title' => __('Status'),
                    'class' => 'input-select',
                    'options' => ['1' => __('Active'), '0' => __('Inactive')]
                ]
            );
        }

        $fieldSet->addField(
            'name',
            'text',
            [
                'name' => 'name',
                'label' => __('Name'),
                'id' => 'name',
                'title' => __('Name'),
                'required' => false
            ]
        );
        $fieldSet->addField(
            'salesrep_email',
            'text',
            [
                'name' => 'salesrep_email',
                'label' => __('Email'),
                'class' => 'validate-email',
                'title' => __('Sales Rep Email'),
                'required' => false
            ]
        );

        $fieldSet->addField(
            'phone_number',
            'text',
            [
                'name' => 'phone_number',
                'label' => __('Phone Number'),
                'id' => 'phone_number',
                'title' => __('Phone Number'),
                'required' => false
            ]
        );

        $fieldSet->addField(
            'commission_rate',
            'text',
            [
                'name' => 'commission_rate',
                'label' => __('Commission Rate in %'),
                'title' => __('Commission Rate in %'),
                'required' => false
            ]
        );
        $fieldSet->addField(
            'avatar',
            'image',
            [
                'name' => 'avatar',
                'label' => __('Avatar'),
                'id' => 'avatar',
                'title' => __('Avatar'),
                'required' => false,
                'note' => 'Allow image type: jpg, jpeg, gif, png',
                'renderer' => Image::class,
                'class' => 'avatar-i',
            ]
        );

        $fieldSet->addField(
            'additional_info',
            'textarea',
            [
                'name' => 'additional_info',
                'label' => __('Additional Info'),
                'id' => 'additional_info',
                'title' => __('Additonal Info'),
                'required' => false
            ]
        );

        $data = $salesRep->getData();
        $form->setValues($data);
        $this->setForm($form);

        return parent::_prepareForm();
    }


}
