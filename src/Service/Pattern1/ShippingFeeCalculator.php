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
        // --- 1. 冷凍商品かつ離島 → 配送不可 ---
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
            return ShippingFee::unavailable('離島には冷凍商品を配送できません');
        }

        // --- 2. 大型商品かつ離島 → 配送不可 ---
        $hasLargeItem = false;
        foreach ($items as $item) {
            if ($item->largeSize) {
                $hasLargeItem = true;
                break;
            }
        }

        if ($hasLargeItem && $address->remoteIsland) {
            return ShippingFee::unavailable('離島には大型商品を配送できません');
        }

        // --- 3. 5,000円以上 → 送料無料 ---
        $order = $this->orderRepository->findById($orderId);

        if ($order->totalAmount >= 5000) {
            return ShippingFee::free('5,000円以上で送料無料');
        }

        // --- 4. プレミアム会員 → 送料無料 ---
        $customer = $this->customerRepository->findById($customerId);

        if (MembershipRank::Premium === $customer->rank) {
            return ShippingFee::free('プレミアム会員は送料無料');
        }

        // --- 5. 通常送料 ---
        return ShippingFee::fee(500, '通常送料');
    }
}
