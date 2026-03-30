<?php

namespace App\Repository;

use App\Data\Order;

final readonly class OrderRepository
{
    public function findById(int $id): Order
    {
        // Fake implementation for demonstration purposes
        return match ($id) {
            1 => new Order(10000),
            2 => new Order(5000),
            3 => new Order(2000),
            4 => new Order(3000),
            default => throw new \InvalidArgumentException("Order with ID $id not found."),
        };
    }
}
