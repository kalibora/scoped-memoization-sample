<?php

namespace App\Service\Pattern2;

use App\Data\ShippingFee;

interface ShippingRuleInterface
{
    /**
     * If the rule applies, return the shipping fee. Otherwise, return null.
     */
    public function resolve(int $orderId, int $customerId): ?ShippingFee;
}
