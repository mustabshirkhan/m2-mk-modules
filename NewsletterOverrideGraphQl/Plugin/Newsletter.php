<?php

namespace MkMage\NewsletterOverrideGraphQl\Plugin;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Newsletter\Model\SubscriberFactory;

/**
 * This plugin will save subscriber name of newsletter subscriber.
 */
class Newsletter
{
    public function __construct(
        private SubscriberFactory $_subscriberFactory
    )
    {

    }

    public function afterResolve(
        $subject,
        $result,
        Field $field,
        $context,
        ResolveInfo $info,
        array $value = null,
        array $args = null
    )
    {
        $subscriber = $this->_subscriberFactory->create()->loadByEmail($args['email']);
        if ($subscriber->getId()) {
            $subscriber->setSubscriberName(isset($args['name']) ? trim($args['name']) : '');
            $subscriber->save();
        }
        return $result;
    }
}
