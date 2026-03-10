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
 * Sales Representative SalesRepresentativeSource
 *
 * @category MkMage
 * @package MkMage_SalesRepresentative
 */

namespace MkMage\SalesRepresentative\Model\Customer\Attribute\Source;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

class SalesRepresentativeSource extends AbstractSource
{
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        private \Magento\User\Model\ResourceModel\User\CollectionFactory $userCollectionFactory,
        array $data = []
    ) {
//        $this->_userCollectionFactory = $userCollectionFactory;
    }

    /**
     * @return array
     */
    public function getAllOptions(): array
    {
        $this->_options = [];

        $salesRepCollection = $this->userCollectionFactory->create();
        if ($salesRepCollection) {
            foreach ($salesRepCollection as $salesRepData) {
                if ($salesRepData->getRole()->getRoleName() == 'SalesRep') {
                    $this->_options[] = ['value' => $salesRepData->getUserId(), 'label' => $salesRepData->getFirstName() . " " . $salesRepData->getLastName()];
                }
            }
        }

        return $this->_options;
    }
}
