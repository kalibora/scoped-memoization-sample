<?php

namespace App\Service\Pattern2\ShippingRule;

use App\Data\ShippingFee;
use App\Repository\AddressRepository;
use App\Repository\ItemRepository;
use App\Service\Pattern2\ShippingRuleInterface;

final readonly class FrozenItemToRemoteIslandRule implements ShippingRuleInterface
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

        return null;
    }
}
