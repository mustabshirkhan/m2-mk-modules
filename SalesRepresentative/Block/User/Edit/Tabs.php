<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace MkMage\SalesRepresentative\Block\User\Edit;

/**
 * User page left menu
 *
 * @author      MkMage Ecommerce Team <ecommerce@MkMage.com>
 * @since 100.0.2
 */
class Tabs extends \Magento\User\Block\User\Edit\Tabs
{
    /**
     * @var \MkMage\SalesRepresentative\Helper
     */
    protected $_helper;

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Json\EncoderInterface $jsonEncoder,
        \Magento\Backend\Model\Auth\Session $authSession,
        \MkMage\SalesRepresentative\Helper\Data $helper,
        array $data = []
    ) {
        parent::__construct($context, $jsonEncoder, $authSession);
        $this->_helper = $helper;
    }

    /**
     * @return $this
     */
    protected function _beforeToHtml()
    {
        if($this->isModuleEnable()) {
            $this->addTabAfter(
                'additonal_info_section',
                [
                    'label' => __('Additional Information'),
                    'title' => __('Additional Information'),
                    'content' => $this->getLayout()->createBlock(
                        \MkMage\SalesRepresentative\Block\Adminhtml\User\Edit\Tab\AdditionalInfo::class,
                        'user.roles.grid.addtional_info'
                    )->toHtml()
                ],
                'roles_section'
            );
        }
        return parent::_beforeToHtml();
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
}
