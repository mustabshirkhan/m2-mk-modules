<?php

namespace MkMage\Customerip\Model\Resolver;

use MkMage\Customerip\Api\ConfigResolverInterface;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

class StoreConfigResolver implements ResolverInterface
{
    public function __construct(private ConfigResolverInterface $configResolver)
    {

    }

    /**
     * @inheritdoc
     */
    public function resolve(Field $field, $context, ResolveInfo $info, array $value = null, array $args = null)
    {
        try {
            $output = "";
            $output = $this->configResolver->getIsEnable() ?? false;
        } catch (Exception $e) {
            throw $this->errorMessageFormatter->getFormatted(
                $e,
                __('Unable to add customer ip'),
                'Unable to add custome ip',
                $field,
                $context,
                $info
            );
        }
        return $output;
    }
}
