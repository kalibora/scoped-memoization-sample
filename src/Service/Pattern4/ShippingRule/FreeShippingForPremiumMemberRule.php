<?php

namespace App\Service\Pattern4\ShippingRule;

use App\Data\Customer;
use App\Data\MembershipRank;
use App\Data\ShippingFee;
use App\Repository\CustomerRepository;
use App\Service\Pattern4\ShippingContext;
use App\Service\Pattern4\ShippingRuleInterface;

final readonly class FreeShippingForPremiumMemberRule implements ShippingRuleInterface
{
    public function __construct(
        private CustomerRepository $customerRepository,
    ) {
    }

    public function resolve(ShippingContext $context): ?ShippingFee
    {
        $customer = $context->remember(
            'customer',
            fn () => $this->customerRepository->findById($context->customerId),
        );
        assert($customer instanceof Customer);

        if (MembershipRank::Premium === $customer->rank) {
            return ShippingFee::free('Premium members get free shipping.');
        }

        return null;
    }
}
