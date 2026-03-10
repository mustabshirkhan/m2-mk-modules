<?php

namespace MkMage\SalesRepresentative\Setup\Patch\Data;

use MkMage\SalesRepresentative\Helper\Data;
use MkMage\SalesRepresentative\Service\Config\WriteConfig;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Authorization\Model\Acl\Role\Group as RoleGroup;
use Magento\Authorization\Model\UserContextInterface;
use Magento\Framework\App\State;

class CreateSalesRepRole implements DataPatchInterface
{

    public function __construct(
        private ModuleDataSetupInterface                  $moduleDataSetup,
        private \Magento\Authorization\Model\RoleFactory  $roleFactory, /* Instance of Role*/
        private \Magento\Authorization\Model\RulesFactory $rulesFactory,
        private WriteConfig                               $writeConfig,
        private Data                                      $dataHelper,
        private State                                     $state
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies()
    {
        // TODO: Implement getDependencies() method.
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getAliases()
    {
        // TODO: Implement getAliases() method.
        return [];
    }

    /**
     * @inheritDoc
     */
    public function apply()
    {
        $this->state->setAreaCode('global');
        $role = $this->roleFactory->create();
        $role->setName('SalesRep') //Set Role Name Which you want to create
        ->setPid(0) //set parent role id of your role
        ->setRoleType(RoleGroup::ROLE_TYPE)
            ->setUserType(UserContextInterface::USER_TYPE_ADMIN);
        $role->save();
        $resources = array_merge(
            $this->dataHelper->getSalesResources(),
            $this->dataHelper->getCustomerResources()
        );

        $rule = $this->rulesFactory->create();
        $role->getResource()->addCommitCallback(function () use ($role, $resources, $rule) {
            $rule->setRoleId($role->getId());
            $rule->setResources($resources);
            $rule->saveRel();
        });

        // set allow sales access config value
        $this->writeConfig->setAllowAccessToSalesConfig("1");
        // set allow customer access config value
        $this->writeConfig->setAllowAccessToCustomerConfig("1");
    }
}
