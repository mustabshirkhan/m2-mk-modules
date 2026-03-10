<?php

namespace MkMage\SalesRepresentative\Model\Plugin\Customer\Ui\Component;

use \Magento\Backend\Model\Auth\Session;

class HideSalesRepColumn
{
    protected $authSession;
    /**
     * @var \MkMage\SalesRepresentative\Helper
     */
    protected $_helper;

    public function __construct(Session $authSession, \MkMage\SalesRepresentative\Helper\Data $helper)
    {
        $this->authSession = $authSession;
        $this->_helper = $helper;
    }

    public function afterGetList(\Magento\Customer\Ui\Component\Listing\AttributeRepository $subject, $result)
    {
    	if($this->hideSalesRepColumn() || !$this->isModuleEnable()) {
	    	$salesRepResult = $result;
	    	if(isset($salesRepResult['sales_representative_id']) && $salesRepResult['sales_representative_id']) {
		    	$salesRepResult['sales_representative_id']['is_visible_in_grid'] = 0;
		    	$salesRepResult['sales_representative_id']['is_filterable_in_grid'] = 0;
		    	$salesRepResult['sales_representative_id']['is_used_in_grid'] = 0;
		    	$salesRepResult['sales_representative_id']['is_searchable_in_grid'] = false;

		        return $salesRepResult;
		    }
    	}
    	return $result;
    }

    public function getCurrentUser()
    {
        return $this->authSession->getUser();
    }

    public function hideSalesRepColumn() {
        if ($this->getCurrentUser()->getRole()->getRoleName() == 'SalesRep') {
            return true;
        }
        return false;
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