<?php

namespace App\Actions\Order;

use App\DTOs\Order\CreateOrderDTO;
use App\Models\Order;
use App\Services\OrderService;

class CreateOrderAction
{
    public function __construct(
        protected OrderService $service
    ) {}

    public function execute(CreateOrderDTO $dto): Order
    {
        return $this->service->create($dto);
    }
}
