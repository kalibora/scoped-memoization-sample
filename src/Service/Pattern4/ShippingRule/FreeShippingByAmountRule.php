<?php

namespace App\Service\Pattern4\ShippingRule;

use App\Data\Order;
use App\Data\ShippingFee;
use App\Repository\OrderRepository;
use App\Service\Pattern4\ShippingContext;
use App\Service\Pattern4\ShippingRuleInterface;

final readonly class FreeShippingByAmountRule implements ShippingRuleInterface
{
    public function __construct(
        private OrderRepository $orderRepository,
    ) {
    }

    public function resolve(ShippingContext $context): ?ShippingFee
    {
        $order = $context->remember(
            'order',
            fn () => $this->orderRepository->findById($context->orderId),
        );
        assert($order instanceof Order);

        if ($order->totalAmount >= 5000) {
            return ShippingFee::free('5,000円以上で送料無料');
        }

        return null;
    }
}
