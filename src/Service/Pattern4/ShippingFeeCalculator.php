<?php

namespace App\Service\Pattern4;

use App\Data\ShippingFee;

final readonly class ShippingFeeCalculator
{
    /**
     * @param list<ShippingRuleInterface> $rules
     */
    public function __construct(
        private array $rules,
    ) {
    }

    public function calculate(int $orderId, int $customerId): ShippingFee
    {
        $context = new ShippingContext(
            orderId: $orderId,
            customerId: $customerId,
        );

        foreach ($this->rules as $rule) {
            $fee = $rule->resolve($context);

            if (null !== $fee) {
                return $fee;
            }
        }

        throw new \LogicException('No shipping rule matched.');
    }
}
