<?php

namespace App\Service\Pattern2\ShippingRule;

use App\Data\ShippingFee;
use App\Repository\AddressRepository;
use App\Service\Pattern2\ShippingRuleInterface;

final readonly class RemoteIslandRule implements ShippingRuleInterface
{
    public function __construct(
        private AddressRepository $addressRepository,
    ) {
    }

    public function resolve(int $orderId, int $customerId): ?ShippingFee
    {
        $address = $this->addressRepository->findShippingAddressByOrderId($orderId);

        if (false === $address->remoteIsland) {
            return null;
        }

        return ShippingFee::unavailable('離島配送不可');
    }
}
