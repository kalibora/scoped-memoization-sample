<?php

namespace App\Service\Pattern1;

use App\Data\MembershipRank;
use App\Data\ShippingFee;
use App\Repository\AddressRepository;
use App\Repository\CustomerRepository;
use App\Repository\ItemRepository;
use App\Repository\OrderRepository;

final readonly class ShippingFeeCalculator
{
    public function __construct(
        private AddressRepository $addressRepository,
        private OrderRepository $orderRepository,
        private ItemRepository $itemRepository,
        private CustomerRepository $customerRepository,
    ) {
    }

    public function calculate(int $orderId, int $customerId): ShippingFee
    {
        // --- 1. Frozen items to remote islands -> unavailable ---
        $items = $this->itemRepository->findByOrderId($orderId);
        $address = $this->addressRepository->findShippingAddressByOrderId($orderId);

        $hasFrozenItem = false;
        foreach ($items as $item) {
            if ($item->requiresCoolShipping) {
                $hasFrozenItem = true;
                break;
            }
        }

        if ($hasFrozenItem && $address->remoteIsland) {
            return ShippingFee::unavailable('Frozen items cannot be shipped to remote islands.');
        }

        // --- 2. Large items to remote islands -> unavailable ---
        $hasLargeItem = false;
        foreach ($items as $item) {
            if ($item->largeSize) {
                $hasLargeItem = true;
                break;
            }
        }

        if ($hasLargeItem && $address->remoteIsland) {
            return ShippingFee::unavailable('Large items cannot be shipped to remote islands.');
        }

        // --- 3. Orders of 5,000 yen or more -> free shipping ---
        $order = $this->orderRepository->findById($orderId);

        if ($order->totalAmount >= 5000) {
            return ShippingFee::free('Free shipping for orders of 5,000 yen or more.');
        }

        // --- 4. Premium members -> free shipping ---
        $customer = $this->customerRepository->findById($customerId);

        if (MembershipRank::Premium === $customer->rank) {
            return ShippingFee::free('Premium members get free shipping.');
        }

        // --- 5. Standard shipping fee ---
        return ShippingFee::fee(500, 'Standard shipping fee');
    }
}
