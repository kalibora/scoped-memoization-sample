<?php

namespace App\Service\Pattern5\ShippingRule;

use App\Data\ShippingFee;
use App\Repository\AddressRepository;
use App\Repository\ItemRepository;
use App\Service\Pattern5\ContextKey\AddressKey;
use App\Service\Pattern5\ContextKey\ItemsKey;
use App\Service\Pattern5\ShippingContext;
use App\Service\Pattern5\ShippingRuleInterface;

final readonly class LargeItemToRemoteIslandRule implements ShippingRuleInterface
{
    public function __construct(
        private ItemRepository $itemRepository,
        private AddressRepository $addressRepository,
    ) {
    }

    public function resolve(ShippingContext $context): ?ShippingFee
    {
        $items = $context->remember(
            new ItemsKey(),
            fn () => $this->itemRepository->findByOrderId($context->orderId),
        );

        $address = $context->remember(
            new AddressKey(),
            fn () => $this->addressRepository->findShippingAddressByOrderId($context->orderId),
        );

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
