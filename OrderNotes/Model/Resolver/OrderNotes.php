<?php

namespace MkMage\OrderNotes\Model\Resolver;

use MkMage\OrderNotes\Model\OrderNotes as OrderNotesModel;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

class OrderNotes implements ResolverInterface
{
    public function __construct(private OrderNotesModel $orderNotes)
    {

    }

    /**
     * @inheritdoc
     */
    public function resolve(Field $field, $context, ResolveInfo $info, array $value = null, array $args = null)
    {
        $output = [];
        if (empty($args['input']['cart_id'])) {
            throw new GraphQlInputException(__('Required parameter "cart_id" is missing'));
        }
        $orderNotes = $args['input']['order_notes'];
        $cartId = $args['input']['cart_id'];
        try {
            $this->orderNotes->execute($cartId, $orderNotes);
        } catch (Exception $e) {
            throw $this->errorMessageFormatter->getFormatted(
                $e,
                __('Unable to add order notes'),
                'Unable to add order notes',
                $field,
                $context,
                $info
            );
        }
        $output['success_message'] = __('Order notes successfully added.');
        return $output;
    }
}
