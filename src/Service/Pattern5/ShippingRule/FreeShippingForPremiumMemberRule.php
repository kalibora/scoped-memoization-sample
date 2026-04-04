<?php

namespace App\Service\Pattern5\ShippingRule;

use App\Data\MembershipRank;
use App\Data\ShippingFee;
use App\Repository\CustomerRepository;
use App\Service\Pattern5\ContextKey\CustomerKey;
use App\Service\Pattern5\ShippingContext;
use App\Service\Pattern5\ShippingRuleInterface;

final readonly class FreeShippingForPremiumMemberRule implements ShippingRuleInterface
{
    public function __construct(
        private CustomerRepository $customerRepository,
    ) {
    }

    public function resolve(ShippingContext $context): ?ShippingFee
    {
        $customer = $context->remember(
            new CustomerKey(),
            fn () => $this->customerRepository->findById($context->customerId),
        );

        if (MembershipRank::Premium === $customer->rank) {
            return ShippingFee::free('Premium members get free shipping.');
        }

        return null;
    }
}
