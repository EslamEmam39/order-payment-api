<?php

namespace App\Interfaces;

interface OrderItemRepositoryInterface
{
    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    public function insert(array $items): void;

    public function deleteByOrder(int $orderId): void;
}
