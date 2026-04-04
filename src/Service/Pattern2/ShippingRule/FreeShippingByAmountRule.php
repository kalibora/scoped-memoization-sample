<?php

namespace App\Service\Pattern2\ShippingRule;

use App\Data\ShippingFee;
use App\Repository\OrderRepository;
use App\Service\Pattern2\ShippingRuleInterface;

final readonly class FreeShippingByAmountRule implements ShippingRuleInterface
{
    public function __construct(
        private OrderRepository $orderRepository,
    ) {
    }

    public function resolve(int $orderId, int $customerId): ?ShippingFee
    {
        $order = $this->orderRepository->findById($orderId);

        if ($order->totalAmount >= 5000) {
            return ShippingFee::free('5,000円以上で送料無料');
        }

        return null;
    }
}
