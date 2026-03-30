<?php

namespace App\Repository;

use App\Data\Customer;
use App\Data\MembershipRank;

final readonly class CustomerRepository
{
    public function findById(int $id): Customer
    {
        // Fake implementation for demonstration purposes
        return match ($id) {
            1 => new Customer(MembershipRank::Premium),
            2 => new Customer(MembershipRank::Normal),
            default => throw new \InvalidArgumentException("Customer with ID $id not found."),
        };
    }
}
