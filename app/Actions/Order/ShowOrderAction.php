<?php

namespace App\Actions\Order;

use App\Models\Order;
use App\Services\OrderService;

class ShowOrderAction
{
    public function __construct(
        protected OrderService $service,
    ) {}

    public function execute(Order $order): Order
    {
        return $this->service->find($order->id);
    }
}
