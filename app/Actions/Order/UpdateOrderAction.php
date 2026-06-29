<?php

namespace App\Actions\Order;

use App\DTOs\Order\UpdateOrderDTO;
use App\Models\Order;
use App\Services\OrderService;

class UpdateOrderAction
{
    public function __construct(
        protected OrderService $service
    ) {}

    public function execute(Order $order, UpdateOrderDTO $dto): Order
    {

        return $this->service->update(
            $order,
            $dto
        );
    }
}
