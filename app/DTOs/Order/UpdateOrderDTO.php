<?php

namespace App\DTOs\Order;

use App\DTOs\Order\OrderItemDTO;
use App\Enums\OrderStatus;

readonly class UpdateOrderDTO
{
    /**
     * @param  OrderItemDTO[]  $items
     */
    public function __construct(
        public OrderStatus $status,
        public array $items,
    ) {}

    public function total(): float
    {
        return array_reduce(
            $this->items,
            function (float $total, OrderItemDTO $item) {
                return $total + $item->subtotal();
            },
            0
        );
    }
}
