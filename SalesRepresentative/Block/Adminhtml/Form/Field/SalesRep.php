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

/**
 * HTML select element block with customer groups options
 */
class SalesRep extends \Magento\Framework\View\Element\Html\Select
{
    /**
     * Customer groups cache
     *
     * @var array
     */
    private $_inputGroups;

    protected $userCollectionFactory;
    /**
     * Construct
     *
     * @param \Magento\Framework\View\Element\Context $context
     * @param \Magento\User\Model\ResourceModel\User\CollectionFactory $userCollectionFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Context $context,
        \Magento\User\Model\ResourceModel\User\CollectionFactory $userCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->userCollectionFactory = $userCollectionFactory;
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
            $adminUsers = $this->userCollectionFactory->create();
            // Add your Dropdown values here
            $this->_inputGroups = $this->getCustomerGroupData($adminUsers);
        }
        return $this->_inputGroups;
    }

    public function getCustomerGroupData($customerGroups)
    {
        $customerData = [];
        foreach ($customerGroups as $groupData) {
            if ($groupData->getRole()->getRoleName() == 'SalesRep') {
                $customerData[$groupData->getId()] = $groupData->getName();
            }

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
                $this->addOption($inputId, $inputLabel);
            }
        }
        return parent::_toHtml();
    }
}
