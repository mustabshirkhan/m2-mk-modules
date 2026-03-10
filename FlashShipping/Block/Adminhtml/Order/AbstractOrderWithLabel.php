<?php

namespace MkMage\FlashShipping\Block\Adminhtml\Order;

use Magento\Shipping\Helper\Data as ShippingHelper;
use Magento\Tax\Helper\Data as TaxHelper;
use MkMage\FlashShipping\Helper\Data;

/**
 * Overriding shipping information block in order view.
 */
class AbstractOrderWithLabel extends \Magento\Sales\Block\Adminhtml\Order\AbstractOrder
{
    public function __construct(\Magento\Backend\Block\Template\Context $context, \Magento\Framework\Registry $registry, \Magento\Sales\Helper\Admin $adminHelper, private Data $dataHelper, array $data = [], ?ShippingHelper $shippingHelper = null, ?TaxHelper $taxHelper = null)
    {
        parent::__construct($context, $registry, $adminHelper, $data, $shippingHelper, $taxHelper);
    }

    /**
     * @return string
     */
    public function getPrintLabelLink(): string
    {
        return str_replace(
            ['{label_dir}', '{print_label}'],
            [$this->dataHelper::PRINT_LABEL_DIR, $this->getPrintLabel()],
            '/{label_dir}/{print_label}'
        );
    }

    /**
     * @return string|null
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getPrintLabel(): string|null
    {
        return $this->getOrder()->getTracksCollection()->getLastItem()->getPrintLabel();
    }
}
