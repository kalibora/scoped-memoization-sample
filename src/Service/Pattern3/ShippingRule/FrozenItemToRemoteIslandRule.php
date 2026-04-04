<?php

namespace App\Service\Pattern3\ShippingRule;

use App\Data\ShippingFee;
use App\Service\Pattern3\ShippingContext;
use App\Service\Pattern3\ShippingRuleInterface;

final readonly class FrozenItemToRemoteIslandRule implements ShippingRuleInterface
{
    public function resolve(ShippingContext $context): ?ShippingFee
    {
        $hasFrozenItem = false;
        foreach ($context->items as $item) {
            if ($item->requiresCoolShipping) {
                $hasFrozenItem = true;
                break;
            }
        }

        if ($hasFrozenItem && $context->address->remoteIsland) {
            return ShippingFee::unavailable('離島には冷凍商品を配送できません');
        }

        return null;
    }
}
