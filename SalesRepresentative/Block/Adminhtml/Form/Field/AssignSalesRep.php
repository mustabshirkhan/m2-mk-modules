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

namespace MkMage\SalesRepresentative\Block\Adminhtml\Form\Field;

use Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray;

class AssignSalesRep extends AbstractFieldArray
{

    /**
     * @var Inputgroup
     */
    protected $_groupRenderer;

    /**
     * @var Inputgroup
     */
    protected $_salesRepRenderer;

    /**
     * Retrieve group column renderer
     *
     * @return Inputgroup
     */
    protected function _getGroupRenderer()
    {
        if (!$this->_groupRenderer) {
            $this->_groupRenderer = $this->getLayout()->createBlock(
                \MkMage\SalesRepresentative\Block\Adminhtml\Form\Field\CustomerGroup::class,
                '',
                ['data' => ['is_render_to_js_template' => true]]
            );
            $this->_groupRenderer->setClass('dropdown_group_select');
        }
        return $this->_groupRenderer;
    }

    /**
     * Retrieve group column renderer
     *
     * @return Inputgroup
     */
    protected function _getSalesRepRenderer()
    {
        if (!$this->_salesRepRenderer) {
            $this->_salesRepRenderer = $this->getLayout()->createBlock(
                \MkMage\SalesRepresentative\Block\Adminhtml\Form\Field\SalesRep::class,
                '',
                ['data' => ['is_render_to_js_template' => true]]
            );
            $this->_salesRepRenderer->setClass('dropdown_group_select');
        }
        return $this->_salesRepRenderer;
    }

    protected function _prepareToRender()
    {
        $this->addColumn(
            'customer_group',
            ['label' => __('Customer Group'),'size' => '130px',
                'renderer' => $this->_getGroupRenderer(), 'class' => 'required-entry']
        );

        $this->addColumn(
            'sales_representative',
            ['label' => __('Sales Representative Name'),'size' => '130px',
                'renderer' => $this->_getSalesRepRenderer(), 'class' => 'required-entry']
        );

        $this->_addAfter = false;
        $this->_addButtonLabel = __('Add More Field');
    }

    /**
     * Prepare existing row data object
     *
     * @param \Magento\Framework\DataObject $row
     * @return void
     */
    protected function _prepareArrayRow(\Magento\Framework\DataObject $row)
    {
        $options = [];

        $customerGroup = $row->getCustomerGroup();
        $salesRep = $row->getSalesRepresentative();
        if ($customerGroup !== null) {
            $options['option_' . $this->_getGroupRenderer()->calcOptionHash($customerGroup)] = 'selected="selected"';
        }

        if ($salesRep !== null) {
            $options['option_' . $this->_getSalesRepRenderer()->calcOptionHash($salesRep)]
                  = 'selected="selected"';
        }

        $row->setData('option_extra_attrs', $options);
    }
}
