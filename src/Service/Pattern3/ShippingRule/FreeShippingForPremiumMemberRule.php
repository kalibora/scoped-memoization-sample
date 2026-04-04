<?php

namespace App\Service\Pattern3\ShippingRule;

use App\Data\MembershipRank;
use App\Data\ShippingFee;
use App\Service\Pattern3\ShippingContext;
use App\Service\Pattern3\ShippingRuleInterface;

final readonly class FreeShippingForPremiumMemberRule implements ShippingRuleInterface
{
    public function resolve(ShippingContext $context): ?ShippingFee
    {
        if (MembershipRank::Premium === $context->customer->rank) {
            return ShippingFee::free('Premium members get free shipping.');
        }

        return null;
    }
}
