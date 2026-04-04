<?php

namespace App\Service\Pattern4\ShippingRule;

use App\Data\Address;
use App\Data\Item;
use App\Data\ShippingFee;
use App\Repository\AddressRepository;
use App\Repository\ItemRepository;
use App\Service\Pattern4\ShippingContext;
use App\Service\Pattern4\ShippingRuleInterface;

final readonly class FrozenItemToRemoteIslandRule implements ShippingRuleInterface
{
    public function __construct(
        private ItemRepository $itemRepository,
        private AddressRepository $addressRepository,
    ) {
    }

    public function resolve(ShippingContext $context): ?ShippingFee
    {
        /** @var list<Item> $items */
        $items = $context->remember(
            'items',
            fn () => $this->itemRepository->findByOrderId($context->orderId),
        );

        $address = $context->remember(
            'address',
            fn () => $this->addressRepository->findShippingAddressByOrderId($context->orderId),
        );
        assert($address instanceof Address);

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
