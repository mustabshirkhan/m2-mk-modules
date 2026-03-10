<?php
namespace MkMage\SalesRepresentative\Ui\Component\Listing\Column;

use \Magento\Sales\Api\OrderRepositoryInterface;
use \Magento\Framework\View\Element\UiComponent\ContextInterface;
use \Magento\Framework\View\Element\UiComponentFactory;
use \Magento\Ui\Component\Listing\Columns\Column;
use \Magento\Framework\Api\SearchCriteriaBuilder;
use \Magento\User\Model\UserFactory;
use \Magento\Backend\Model\Auth\Session;

class SalesRep extends Column
{
    protected $_orderRepository;
    protected $_searchCriteria;
    protected $authSession;
    /**
     * @var \MkMage\SalesRepresentative\Helper
     */
    protected $_helper;

    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        OrderRepositoryInterface $orderRepository,
        SearchCriteriaBuilder $criteria,
        UserFactory $userFactory,
        Session $authSession,
        \MkMage\SalesRepresentative\Helper\Data $helper,
        array $components = [],
        array $data = []
    ) {
        $this->_orderRepository = $orderRepository;
        $this->_searchCriteria  = $criteria;
        $this->userFactory = $userFactory;
        $this->authSession = $authSession;
        $this->_helper = $helper;
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as & $item) {
                $salesRepName = "";
                $order  = $this->_orderRepository->get($item["entity_id"]);
                $salesRepId = $order->getData("sales_representative_id");

                if ($salesRepId) {
                    $salesRep = $this->userFactory->create()->load($salesRepId);
                    $salesRepName = $salesRep->getFirstName()." ". $salesRep->getLastName();
                }
                $item[$this->getData('name')] = $salesRepName;
            }
        }

        return $dataSource;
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
        if ($this->getCurrentUser()->getRole()->getRoleName() == 'SalesRep' || !$this->isModuleEnable()) {
            $this->_data['config']['componentDisabled'] = true;
        }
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
