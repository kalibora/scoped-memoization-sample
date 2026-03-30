<?php

namespace App\Data;

final readonly class Address
{
    public function __construct(
        public string $prefecture,
        public bool $remoteIsland,
    ) {
    }
}
