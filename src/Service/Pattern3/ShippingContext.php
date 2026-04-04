<?php

namespace App\Service\Pattern3;

use App\Data\Address;
use App\Data\Customer;
use App\Data\Item;
use App\Data\Order;

final readonly class ShippingContext
{
    /**
     * @param list<Item> $items
     */
    public function __construct(
        public Customer $customer,
        public Address $address,
        public Order $order,
        public array $items,
    ) {
    }
}
