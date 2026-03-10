<?php

namespace MkMage\SalesRepresentative\Block\Role;

class Edit extends \Magento\User\Block\Role\Edit
{
    public function __construct(
        protected \Magento\Backend\Block\Template\Context $context,
        protected \Magento\Framework\Json\EncoderInterface $jsonEncoder,
        protected \Magento\Backend\Model\Auth\Session $authSession,
        protected \Magento\Framework\Registry $coreRegistry,
        protected array $data = []
    ) {
        parent::__construct($context, $jsonEncoder, $authSession, $coreRegistry, $data);
    }
    protected function _prepareLayout()
    {
        $role = $this->coreRegistry->registry('current_role');
        if ($role->getId()) {
            $this->addTabAfter(
                'advanced_permissions',
                [
                    'label' => __('Advanced Permissions'),
                    'title' => __('Advanced Permissions'),
                    'content' => $this->getLayout()->createBlock(
                        \MkMage\SalesRepresentative\Block\Role\Tab\AdvancedPermissions::class,
                        'role.advanced_permission'
                    )->toHtml()
                ],
                'roles'
            );
        }

        return parent::_prepareLayout();
    }
}
