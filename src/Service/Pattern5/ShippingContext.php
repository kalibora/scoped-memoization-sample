<?php

namespace App\Service\Pattern5;

final class ShippingContext
{
    /** @var array<class-string, mixed> */
    private array $values = [];

    public function __construct(
        public readonly int $orderId,
        public readonly int $customerId,
    ) {
    }

    /**
     * @template T
     *
     * @param ContextKeyInterface<T> $key
     * @param callable():T           $resolver
     *
     * @return T
     */
    public function remember(ContextKeyInterface $key, callable $resolver): mixed
    {
        if (!array_key_exists($key::class, $this->values)) {
            $this->values[$key::class] = $resolver();
        }

        return $this->values[$key::class];
    }
}
