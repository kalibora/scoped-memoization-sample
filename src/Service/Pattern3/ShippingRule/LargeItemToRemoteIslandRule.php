<?php

namespace App\Service\Pattern3\ShippingRule;

use App\Data\ShippingFee;
use App\Service\Pattern3\ShippingContext;
use App\Service\Pattern3\ShippingRuleInterface;

final readonly class LargeItemToRemoteIslandRule implements ShippingRuleInterface
{
    public function resolve(ShippingContext $context): ?ShippingFee
    {
        $hasLargeItem = false;
        foreach ($context->items as $item) {
            if ($item->largeSize) {
                $hasLargeItem = true;
                break;
            }
        }

        if ($hasLargeItem && $context->address->remoteIsland) {
            return ShippingFee::unavailable('離島には大型商品を配送できません');
        }

        return null;
    }
}
