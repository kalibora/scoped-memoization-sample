<?php

namespace App\Data;

final readonly class Customer
{
    public function __construct(
        public MembershipRank $rank,
    ) {
    }
}
