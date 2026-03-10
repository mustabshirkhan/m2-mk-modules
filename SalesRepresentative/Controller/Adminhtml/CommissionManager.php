<?php
/**
 * MkMage
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this extension to newer
 * version in the future.
 *
 * @category   MkMage
 * @package    SalesRepresentative
 * @copyright  Copyright (c) 2023 MkMage (https://www.MkMage.com/)
 */
declare(strict_types=1);

namespace MkMage\SalesRepresentative\Controller\Adminhtml;

abstract class CommissionManager extends \Magento\Backend\App\Action
{

    const ADMIN_RESOURCE = 'MkMage_SalesRepresentative::MkMage_extensions';
    protected $_coreRegistry;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Registry $coreRegistry
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry
    ) {
        $this->_coreRegistry = $coreRegistry;
        parent::__construct($context);
    }

    /**
     * Init page
     *
     * @param \Magento\Backend\Model\View\Result\Page $resultPage
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function initPage($resultPage)
    {
        $resultPage->setActiveMenu(self::ADMIN_RESOURCE)
            ->addBreadcrumb(__('MkMage'), __('MkMage'))
            ->addBreadcrumb(__('Commissionmanager'), __('Commissionmanager'));
        return $resultPage;
    }
}
