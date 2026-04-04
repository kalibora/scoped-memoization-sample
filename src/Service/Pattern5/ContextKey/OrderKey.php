<?php

namespace App\Service\Pattern5\ContextKey;

use App\Data\Order;
use App\Service\Pattern5\ContextKeyInterface;

/**
 * @implements ContextKeyInterface<Order>
 */
final readonly class OrderKey implements ContextKeyInterface
{
}
