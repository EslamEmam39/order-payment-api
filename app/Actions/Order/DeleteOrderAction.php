<?php

namespace App\Actions\Order;

use App\Models\Order;
use App\Services\OrderService;

class DeleteOrderAction
{
    public function __construct(
        protected OrderService $service
    ) {}

    public function execute(Order $order): void
    {
        $this->service->delete($order);
    }
}
