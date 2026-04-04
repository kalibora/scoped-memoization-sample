<?php

namespace App\Service\Pattern2\ShippingRule;

use App\Data\ShippingFee;
use App\Service\Pattern2\ShippingRuleInterface;

final readonly class DefaultShippingRule implements ShippingRuleInterface
{
    public function resolve(int $orderId, int $customerId): ShippingFee
    {
        return ShippingFee::fee(500, 'Standard shipping fee');
    }
}
