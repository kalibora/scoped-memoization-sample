<?php

namespace App\Service\Pattern4;

final class ShippingContext
{
    /** @var array<string, mixed> */
    private array $values = [];

    public function __construct(
        public readonly int $orderId,
        public readonly int $customerId,
    ) {
    }

    /**
     * @param callable():mixed $resolver
     */
    public function remember(string $key, callable $resolver): mixed
    {
        if (!array_key_exists($key, $this->values)) {
            $this->values[$key] = $resolver();
        }

        return $this->values[$key];
    }
}
