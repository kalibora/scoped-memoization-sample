<?php

use App\Repository;
use App\Service\Pattern2;
use App\Service\Pattern3;
use App\Service\Pattern4;
use App\Service\Pattern5;
use DI\ContainerBuilder;
use Psr\Container\ContainerInterface;

$builder = new ContainerBuilder();

$builder->addDefinitions([
    Pattern2\ShippingFeeCalculator::class => DI\factory(function (ContainerInterface $c) {
        return new Pattern2\ShippingFeeCalculator([
            $c->get(Pattern2\ShippingRule\FrozenItemToRemoteIslandRule::class),
            $c->get(Pattern2\ShippingRule\LargeItemToRemoteIslandRule::class),
            $c->get(Pattern2\ShippingRule\FreeShippingByAmountRule::class),
            $c->get(Pattern2\ShippingRule\FreeShippingForPremiumMemberRule::class),
            $c->get(Pattern2\ShippingRule\DefaultShippingRule::class),
        ]);
    }),
    Pattern3\ShippingFeeCalculator::class => DI\factory(function (ContainerInterface $c) {
        return new Pattern3\ShippingFeeCalculator([
            $c->get(Pattern3\ShippingRule\FrozenItemToRemoteIslandRule::class),
            $c->get(Pattern3\ShippingRule\LargeItemToRemoteIslandRule::class),
            $c->get(Pattern3\ShippingRule\FreeShippingByAmountRule::class),
            $c->get(Pattern3\ShippingRule\FreeShippingForPremiumMemberRule::class),
            $c->get(Pattern3\ShippingRule\DefaultShippingRule::class),
        ],
            $c->get(Repository\CustomerRepository::class),
            $c->get(Repository\AddressRepository::class),
            $c->get(Repository\OrderRepository::class),
            $c->get(Repository\ItemRepository::class),
        );
    }),
    Pattern4\ShippingFeeCalculator::class => DI\factory(function (ContainerInterface $c) {
        return new Pattern4\ShippingFeeCalculator([
            $c->get(Pattern4\ShippingRule\FrozenItemToRemoteIslandRule::class),
            $c->get(Pattern4\ShippingRule\LargeItemToRemoteIslandRule::class),
            $c->get(Pattern4\ShippingRule\FreeShippingByAmountRule::class),
            $c->get(Pattern4\ShippingRule\FreeShippingForPremiumMemberRule::class),
            $c->get(Pattern4\ShippingRule\DefaultShippingRule::class),
        ]);
    }),
    Pattern5\ShippingFeeCalculator::class => DI\factory(function (ContainerInterface $c) {
        return new Pattern5\ShippingFeeCalculator([
            $c->get(Pattern5\ShippingRule\FrozenItemToRemoteIslandRule::class),
            $c->get(Pattern5\ShippingRule\LargeItemToRemoteIslandRule::class),
            $c->get(Pattern5\ShippingRule\FreeShippingByAmountRule::class),
            $c->get(Pattern5\ShippingRule\FreeShippingForPremiumMemberRule::class),
            $c->get(Pattern5\ShippingRule\DefaultShippingRule::class),
        ]);
    }),
]);

return $builder->build();
