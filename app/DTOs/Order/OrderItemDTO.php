<?php

namespace App\DTOs\Order;

readonly class OrderItemDTO
{
    public function __construct(
        public string $productName,
        public int $quantity,
        public float $unitPrice,
    ) {}

    public function subtotal(): float
    {
        return $this->quantity * $this->unitPrice;
    }
}
