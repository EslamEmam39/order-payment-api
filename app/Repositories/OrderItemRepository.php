<?php

namespace App\Repositories;

use App\Interfaces\OrderItemRepositoryInterface;
use App\Models\OrderItem;

class OrderItemRepository implements OrderItemRepositoryInterface
{
    public function insert(array $items): void
    {
        OrderItem::insert($items);
    }

    public function deleteByOrder(int $orderId): void
    {
        OrderItem::where('order_id', $orderId)->delete();
    }
}
