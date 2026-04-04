<?php

namespace App\Service\Pattern5\ShippingRule;

use App\Data\ShippingFee;
use App\Repository\AddressRepository;
use App\Repository\ItemRepository;
use App\Service\Pattern5\ContextKey\AddressKey;
use App\Service\Pattern5\ContextKey\ItemsKey;
use App\Service\Pattern5\ShippingContext;
use App\Service\Pattern5\ShippingRuleInterface;

final readonly class FrozenItemToRemoteIslandRule implements ShippingRuleInterface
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
