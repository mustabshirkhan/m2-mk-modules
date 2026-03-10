<?php

namespace MkMage\FlashShipping\Model\Resolver;

use MkMage\FlashShipping\Service\FlashApiService;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Quote\Model\Quote\Item as QuoteItem;
use Magento\QuoteGraphQl\Model\Cart\GetCartForUser;
use MkMage\FlashShipping\Exception\FlashShippingRateApiException;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

class FlashShippingRate implements ResolverInterface
{

    /**
     *  this value will use to convert estimatedRate into actual THB value.
     */
    protected $centValue;

    /**
     * @inheritDoc
     */
    public function __construct(
        private GetCartForUser       $getCartForUser,
        private FlashApiService      $flashApiService,
        private ScopeConfigInterface $scopeConfig

    )
    {
        $this->centValue = (int)$this->scopeConfig->getValue('carriers/flashshipping/centsvalue', ScopeInterface::SCOPE_STORE) ?? 100;
    }

    public function resolve(Field $field, $context, ResolveInfo $info, array $value = null, array $args = null)
    {
        try {
            $output = [];
            $maskedCartId = $args['cart_id'];
            $currentUserId = $context->getUserId();
            $storeId = (int)$context->getExtensionAttributes()->getStore()->getId();
            $cart = $this->getCartForUser->execute($maskedCartId, $currentUserId, $storeId);
            $cartItems = $cart->getAllVisibleItems();
            $totalWeight = $this->convertLbsToGrams($this->getTotalWeight($cartItems));
            $shippingAddress = $cart->getShippingAddress();
            $freightRate = $this->flashApiService->estimateRate(
                [
                    'city' => $shippingAddress->getData('city'),
                    'region' => $shippingAddress->getData('region'),
                    'postcode' => $shippingAddress->getData('postcode')
                ],
                $totalWeight
            );
            if (!$freightRate['data']) {
                throw new GraphQlInputException(__("Something went wrong with Flash Express Shipping Contact to administrator."));
                return false;
            }
            if ($freightRate['code'] === 1000) {
                throw new FlashShippingRateApiException($freightRate['message'], $freightRate['code'], null, $freightRate);

            }
            $output['cart_id'] = $maskedCartId;
            $output['total_weight'] = $totalWeight;
            $output['freight_rate'] = (float)($freightRate['data']['estimatePrice'] / $this->centValue); // converting cents to THB
            /** @var QuoteItem $cartItem */
        } catch (FlashShippingRateApiException $e) {
            $e->logError();
            throw new GraphQlInputException(__($e->getFlashApiErrorMessage()));
            return false;
        }
        return $output;

    }

    /**
     * 1 lb = 453.592 g
     * @param float $weight
     * @return float
     */
    private function convertLbsToGrams(float $weight): float
    {
        return $weight * 453.592;
    }

    /**
     * @param array $items
     * @return float
     */
    public function getTotalWeight(array $items): float
    {
        $weight = 0.1;
        foreach ($items as $item) {
            $weight += ($item->getWeight() * $item->getQty());
        }

        return (float)$weight;
    }
}
