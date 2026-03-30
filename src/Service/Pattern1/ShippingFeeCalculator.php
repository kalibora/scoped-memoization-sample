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
        private CustomerRepository $customerRepository,
        private AddressRepository $addressRepository,
        private OrderRepository $orderRepository,
        private ItemRepository $itemRepository,
    ) {
    }

    public function calculate(int $orderId, int $customerId): ShippingFee
    {
        $address = $this->addressRepository->findShippingAddressByOrderId($orderId);
        if ($address->remoteIsland) {
            return ShippingFee::unavailable('離島配送不可');
        }

        $order = $this->orderRepository->findById($orderId);
        if ($order->totalAmount >= 5000) {
            return ShippingFee::free('5,000円以上で送料無料');
        }

        $customer = $this->customerRepository->findById($customerId);
        if (MembershipRank::Premium === $customer->rank) {
            $items = $this->itemRepository->findByOrderId($orderId);

            $hasCoolItem = false;
            foreach ($items as $item) {
                if ($item->requiresCoolShipping) {
                    $hasCoolItem = true;
                    break;
                }
            }

            if ($hasCoolItem) {
                return ShippingFee::fee(150, 'プレミアム会員のクール便手数料半額');
            }

            return ShippingFee::free('プレミアム会員は送料無料');
        }

        $items = $this->itemRepository->findByOrderId($orderId);

        $fee = 500;
        $reason = '通常送料';

        foreach ($items as $item) {
            if ($item->requiresCoolShipping) {
                $fee += 300;
                $reason = '通常送料 + クール便手数料';
                break;
            }
        }

        foreach ($items as $item) {
            if ($item->largeSize) {
                $fee += 400;
                $reason .= ' + 大型商品追加送料';
                break;
            }
        }

        return ShippingFee::fee($fee, $reason);
    }
}
