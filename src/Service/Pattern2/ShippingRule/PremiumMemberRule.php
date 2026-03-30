<?php

namespace App\Service\Pattern2\ShippingRule;

use App\Data\MembershipRank;
use App\Data\ShippingFee;
use App\Repository\CustomerRepository;
use App\Repository\ItemRepository;
use App\Service\Pattern2\ShippingRuleInterface;

final readonly class PremiumMemberRule implements ShippingRuleInterface
{
    public function __construct(
        private CustomerRepository $customerRepository,
        private ItemRepository $itemRepository,
    ) {
    }

    public function resolve(int $orderId, int $customerId): ?ShippingFee
    {
        $customer = $this->customerRepository->findById($customerId);

        if (MembershipRank::Premium !== $customer->rank) {
            return null;
        }

        $items = $this->itemRepository->findByOrderId($orderId);

        foreach ($items as $item) {
            if ($item->requiresCoolShipping) {
                return ShippingFee::fee(150, 'プレミアム会員のクール便手数料半額');
            }
        }

        return ShippingFee::free('プレミアム会員は送料無料');
    }
}
