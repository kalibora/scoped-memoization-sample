<?php

namespace App\Service\Pattern4\ShippingRule;

use App\Data\Address;
use App\Data\Item;
use App\Data\ShippingFee;
use App\Repository\AddressRepository;
use App\Repository\ItemRepository;
use App\Service\Pattern4\ShippingContext;
use App\Service\Pattern4\ShippingRuleInterface;

final readonly class LargeItemToRemoteIslandRule implements ShippingRuleInterface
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
