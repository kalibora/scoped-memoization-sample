<?php

namespace App\Service\Pattern5\ShippingRule;

use App\Data\ShippingFee;
use App\Repository\OrderRepository;
use App\Service\Pattern5\ContextKey\OrderKey;
use App\Service\Pattern5\ShippingContext;
use App\Service\Pattern5\ShippingRuleInterface;

final readonly class FreeShippingByAmountRule implements ShippingRuleInterface
{
    public function __construct(
        private OrderRepository $orderRepository,
    ) {
    }

    public function resolve(ShippingContext $context): ?ShippingFee
    {
        $order = $context->remember(
            new OrderKey(),
            fn () => $this->orderRepository->findById($context->orderId),
        );

        if ($order->totalAmount >= 5000) {
            return ShippingFee::free('5,000円以上で送料無料');
        }

        return null;
    }
}
