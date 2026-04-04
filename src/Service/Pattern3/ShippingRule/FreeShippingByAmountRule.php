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
            return ShippingFee::free('5,000円以上で送料無料');
        }

        return null;
    }
}
