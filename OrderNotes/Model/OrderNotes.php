<?php

namespace MkMage\OrderNotes\Model;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface;

class OrderNotes
{
    public function __construct(
        private MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId,
        private CartRepositoryInterface         $quoteRepository,
        private PaymentInterface                $paymentMethod
    )
    {
    }

    public function getQuoteIdFromMaskedHash(string $cartId): object
    {
        $maskedHashId = $cartId;
        try {
            $cartId = $this->maskedQuoteIdToQuoteId->execute($maskedHashId);
            $quote = $this->quoteRepository->get($cartId);

        } catch (NoSuchEntityException $exception) {
            throw new LocalizedException(
                __('Could not find a cart with ID "%masked_cart_id"', ['masked_cart_id' => $maskedHashId])
            );
        }
        return $quote;
    }

    public function execute(string $cartId, string $orderNotes)
    {
        try {
            $quote = $this->getQuoteIdFromMaskedHash($cartId);
            if (!$quote->getIsActive()) {
                throw new LocalizedException(
                    __('Could not find a cart with ID "%cart_id"', ['cart_id' => $cartId])
                );
            }
//            $extensionAttributes = $this->paymentMethod->getExtensionAttributes();
//            $extensionAttributes->setOrderNotes($orderNotes);
            $quote->setOrderNotes($orderNotes);
            $this->quoteRepository->save($quote);

        } catch (NoSuchEntityException $e) {
            throw new LocalizedException(
                __('Could not find a cart with ID "%cart_id"', ['cart_id' => $cartId])
            );
        }

    }
}
