<?php

namespace App\Service\Pattern2\ShippingRule;

use App\Data\ShippingFee;
use App\Repository\AddressRepository;
use App\Repository\ItemRepository;
use App\Service\Pattern2\ShippingRuleInterface;

final readonly class LargeItemToRemoteIslandRule implements ShippingRuleInterface
{
    public function __construct(
        private ItemRepository $itemRepository,
        private AddressRepository $addressRepository,
    ) {
    }

    public function resolve(int $orderId, int $customerId): ?ShippingFee
    {
        $items = $this->itemRepository->findByOrderId($orderId);
        $address = $this->addressRepository->findShippingAddressByOrderId($orderId);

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

        return null;
    }
}
