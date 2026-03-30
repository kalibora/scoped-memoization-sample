<?php

use App\Service\Pattern2;
use DI\ContainerBuilder;
use Psr\Container\ContainerInterface;

$builder = new ContainerBuilder();

$builder->addDefinitions([
    Pattern2\ShippingFeeCalculator::class => DI\factory(function (ContainerInterface $c) {
        $rule1 = $c->get(Pattern2\ShippingRule\RemoteIslandRule::class);
        assert($rule1 instanceof Pattern2\ShippingRuleInterface);
        $rule2 = $c->get(Pattern2\ShippingRule\FreeShippingByAmountRule::class);
        assert($rule2 instanceof Pattern2\ShippingRuleInterface);
        $rule3 = $c->get(Pattern2\ShippingRule\PremiumMemberRule::class);
        assert($rule3 instanceof Pattern2\ShippingRuleInterface);
        $rule4 = $c->get(Pattern2\ShippingRule\DefaultShippingRule::class);
        assert($rule4 instanceof Pattern2\ShippingRuleInterface);
        
        return new Pattern2\ShippingFeeCalculator([
            $rule1,
            $rule2,
            $rule3,
            $rule4,
        ]);
    }),
]);

return $builder->build();
