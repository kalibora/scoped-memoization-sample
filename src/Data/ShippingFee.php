<?php

namespace App\Data;

final readonly class ShippingFee implements \Stringable
{
    private function __construct(
        public bool $available,
        public int $fee,
        public string $reason,
    ) {
    }

    public function __toString(): string
    {
        if (!$this->available) {
            return "Shipping is unavailable: {$this->reason}";
        }

        if ($this->fee > 0) {
            return "Shipping fee: {$this->fee} yen. Reason: {$this->reason}";
        }

        return "Shipping is free. Reason: {$this->reason}";
    }

    public static function unavailable(string $reason): self
    {
        return new self(false, 0, $reason);
    }

    public static function fee(int $fee, string $reason): self
    {
        return new self(true, $fee, $reason);
    }

    public static function free(string $reason): self
    {
        return new self(true, 0, $reason);
    }
}
