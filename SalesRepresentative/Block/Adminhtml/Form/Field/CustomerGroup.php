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

use Magento\Framework\Api\SearchCriteriaBuilder;

/**
 * HTML select element block with customer groups options
 */
class CustomerGroup extends \Magento\Framework\View\Element\Html\Select
{
    /**
     * Customer groups cache
     *
     * @var array
     */
    private $_inputGroups;

    /**
     * Flag whether to add group all option or no
     *
     * @var bool
     */
    protected $_addGroupAllOption = true;

    /**
     * @var SearchCriteriaBuilder
     */
    protected $searchCriteriaBuilder;

    protected $_groupCollectionFactory;
    /**
     * Construct
     *
     * @param \Magento\Framework\View\Element\Context $context
     * @param GroupManagementInterface $groupManagement
     * @param GroupRepositoryInterface $groupRepository
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Context $context,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        \Magento\Customer\Model\ResourceModel\Group\CollectionFactory $groupCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->_groupCollectionFactory = $groupCollectionFactory;
    }

    /**
     * Retrieve allowed customer groups
     *
     * @param int $groupId return name by customer group id
     * @return array|string
     */
    protected function _getInputTypes($groupId = null)
    {
        if ($this->_inputGroups === null) {

            $customerGroups = $this->_groupCollectionFactory->create()->loadData()->toOptionArray();
            // Add your Dropdown values here
            $this->_inputGroups = $this->getCustomerGroupData($customerGroups);
            //echo "<pre>";
            //var_dump(  $this->_inputGroups);exit;
        }
        return $this->_inputGroups;
    }

    public function getCustomerGroupData($customerGroups)
    {
        $customerData = [];
        foreach ($customerGroups as $groupData) {
            $customerData[$groupData["value"]] = $groupData["label"];
        }

        return $customerData;
    }
    /**
     * @param string $value
     * @return $this
     */
    public function setInputName($value)
    {
        return $this->setName($value);
    }

    /**
     * Render block HTML
     *
     * @return string
     */
    public function _toHtml()
    {
        if (!$this->getOptions()) {
            foreach ($this->_getInputTypes() as $inputId => $inputLabel) {
                $this->addOption($inputId, addslashes($inputLabel));
            }
        }
        return parent::_toHtml();
    }
}
