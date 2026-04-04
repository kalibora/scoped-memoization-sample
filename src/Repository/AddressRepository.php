<?php

namespace App\Repository;

use App\Data\Address;

final readonly class AddressRepository
{
    public function findShippingAddressByOrderId(int $orderId): Address
    {
        // Fake implementation for demonstration purposes
        return match ($orderId) {
            1 => new Address('Okinawa', true),
            2 => new Address('Okinawa', true),
            3 => new Address('Tokyo', false),
            4 => new Address('Osaka', false),
            default => throw new \InvalidArgumentException("Order with ID $orderId not found."),
        };
    }
}
