<?php

namespace App\Repository;

use App\Data\Item;

final readonly class ItemRepository
{
    /**
     * @return list<Item>
     */
    public function findByOrderId(int $orderId): array
    {
        // Fake implementation for demonstration purposes
        return match ($orderId) {
            1 => [
                new Item(requiresCoolShipping: true, largeSize: false),
            ],
            2 => [
                new Item(requiresCoolShipping: false, largeSize: false),
                new Item(requiresCoolShipping: false, largeSize: true),
            ],
            3 => [
                new Item(requiresCoolShipping: false, largeSize: true),
                new Item(requiresCoolShipping: false, largeSize: true),
            ],
            4 => [
                new Item(requiresCoolShipping: true, largeSize: true),
            ],
            default => [],
        };
    }
}
