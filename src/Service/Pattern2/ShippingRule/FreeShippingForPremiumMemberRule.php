<?php

namespace App\Service\Pattern2\ShippingRule;

use App\Data\MembershipRank;
use App\Data\ShippingFee;
use App\Repository\CustomerRepository;
use App\Service\Pattern2\ShippingRuleInterface;

final readonly class FreeShippingForPremiumMemberRule implements ShippingRuleInterface
{
    public function __construct(
        private CustomerRepository $customerRepository,
    ) {
    }

    public function resolve(int $orderId, int $customerId): ?ShippingFee
    {
        $customer = $this->customerRepository->findById($customerId);

        if (MembershipRank::Premium === $customer->rank) {
            return ShippingFee::free('Premium members get free shipping.');
        }

        return null;
    }
}
