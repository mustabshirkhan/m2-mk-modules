<?php
namespace MkMage\SalesRepresentative\Ui\Component\Listing\Column;

use \Magento\Framework\View\Element\UiComponent\ContextInterface;
use \Magento\Framework\View\Element\UiComponentFactory;
use \Magento\Ui\Component\Listing\Columns\Column;
use \Magento\Backend\Model\Auth\Session;

class CustomerSalesRep extends Column
{
    protected $authSession;

    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        Session $authSession,
        array $components = [],
        array $data = []
    ) {
        $this->authSession = $authSession;
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function getCurrentUser()
    {
        return $this->authSession->getUser();
    }

    /**
     * Prepare component configuration
     * @return void
     */
    public function prepare()
    {
        parent::prepare();
        if ($this->getCurrentUser()->getRole()->getRoleName() == 'SalesRep') {
            $this->_data['config']['componentDisabled'] = true;
        }
    }
}
