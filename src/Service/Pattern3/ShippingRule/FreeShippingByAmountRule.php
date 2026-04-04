<?php

namespace App\Service\Pattern3\ShippingRule;

use App\Data\ShippingFee;
use App\Service\Pattern3\ShippingContext;
use App\Service\Pattern3\ShippingRuleInterface;

final readonly class FreeShippingByAmountRule implements ShippingRuleInterface
{
    public function resolve(ShippingContext $context): ?ShippingFee
    {
        if ($context->order->totalAmount >= 5000) {
            return ShippingFee::free('Free shipping for orders of 5,000 yen or more.');
        }

        return null;
    }
}
