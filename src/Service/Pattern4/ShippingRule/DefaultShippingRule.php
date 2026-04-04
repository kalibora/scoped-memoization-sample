<?php

namespace App\Service\Pattern4\ShippingRule;

use App\Data\ShippingFee;
use App\Service\Pattern4\ShippingContext;
use App\Service\Pattern4\ShippingRuleInterface;

final readonly class DefaultShippingRule implements ShippingRuleInterface
{
    public function resolve(ShippingContext $context): ShippingFee
    {
        return ShippingFee::fee(500, 'Standard shipping fee');
    }
}
