<?php

namespace App\DTOs\Order;

readonly class CreateOrderDTO
{
    /**
     * @param  OrderItemDTO[]  $items
     */
    public function __construct(
        public int $userId,
        public array $items,
    ) {}

    public function total(): float
    {
        return array_reduce(
            $this->items,
            fn ($total, OrderItemDTO $item) => $total + $item->subtotal(),
            0
        );
    }
}
