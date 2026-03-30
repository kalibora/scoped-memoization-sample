<?php

namespace App\Service\Pattern2\ShippingRule;

use App\Data\ShippingFee;
use App\Repository\ItemRepository;
use App\Service\Pattern2\ShippingRuleInterface;

final readonly class DefaultShippingRule implements ShippingRuleInterface
{
    public function __construct(
        private ItemRepository $itemRepository,
    ) {
    }

    public function resolve(int $orderId, int $customerId): ShippingFee
    {
        $items = $this->itemRepository->findByOrderId($orderId);

        $fee = 500;
        $reason = '通常送料';

        foreach ($items as $item) {
            if ($item->requiresCoolShipping) {
                $fee += 300;
                $reason .= ' + クール便手数料';
                break;
            }
        }

        foreach ($items as $item) {
            if ($item->largeSize) {
                $fee += 400;
                $reason .= ' + 大型商品追加送料';
                break;
            }
        }

        return ShippingFee::fee($fee, $reason);
    }
}
