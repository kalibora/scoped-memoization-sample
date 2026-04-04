<?php

namespace App\Service\Pattern3;

use App\Data\ShippingFee;
use App\Repository\AddressRepository;
use App\Repository\CustomerRepository;
use App\Repository\ItemRepository;
use App\Repository\OrderRepository;

final readonly class ShippingFeeCalculator
{
    /**
     * @param list<ShippingRuleInterface> $rules
     */
    public function __construct(
        private array $rules,
        private CustomerRepository $customerRepository,
        private AddressRepository $addressRepository,
        private OrderRepository $orderRepository,
        private ItemRepository $itemRepository,
    ) {
    }

    public function calculate(int $orderId, int $customerId): ShippingFee
    {
        // Load all required data up front.
        $context = new ShippingContext(
            customer: $this->customerRepository->findById($customerId),
            address: $this->addressRepository->findShippingAddressByOrderId($orderId),
            order: $this->orderRepository->findById($orderId),
            items: $this->itemRepository->findByOrderId($orderId),
        );

        foreach ($this->rules as $rule) {
            $fee = $rule->resolve($context);

            if (null !== $fee) {
                return $fee;
            }
        }

        throw new \LogicException('No shipping rule matched.');
    }
}
