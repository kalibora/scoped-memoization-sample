<?php

namespace App\Data;

final readonly class Order
{
    public function __construct(
        public int $totalAmount,
    ) {
    }
}
