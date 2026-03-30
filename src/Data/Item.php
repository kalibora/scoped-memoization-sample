<?php

namespace App\Data;

final readonly class Item
{
    public function __construct(
        public bool $requiresCoolShipping,
        public bool $largeSize,
    ) {
    }
}
