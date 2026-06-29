<?php

namespace App\Services;

use App\DTOs\Order\CreateOrderDTO;
use App\DTOs\Order\UpdateOrderDTO;
use App\Enums\OrderStatus;
use App\Exceptions\OrderCannotBeDeletedException;
use App\Interfaces\OrderItemRepositoryInterface;
use App\Interfaces\OrderRepositoryInterface;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        protected OrderRepositoryInterface $orders,
        protected OrderItemRepositoryInterface $orderItems,
    ) {}

    public function create(CreateOrderDTO $dto): Order
    {
        return DB::transaction(function () use ($dto) {

            $order = $this->orders->create([
                'user_id' => $dto->userId,
                'status' => OrderStatus::Pending,
                'total' => $dto->total(),
            ]);

            $this->orderItems->insert(
                $this->prepareItems($dto->items, $order->id)
            );

            return $this->orders->findById($order->id);
        });
    }

    public function find(int $id): Order
    {
        return $this->orders->findById($id);
    }

    public function update(Order $order, UpdateOrderDTO $dto): Order
    {
        return DB::transaction(function () use ($order, $dto) {

            $this->orders->update($order, [
                'status' => $dto->status,
                'total' => $dto->total(),
            ]);

            $this->orderItems->deleteByOrder($order->id);

            $this->orderItems->insert(
                $this->prepareItems($dto->items, $order->id)
            );

            return $this->orders->findById($order->id);
        });
    }

    public function delete(Order $order): void
    {
        if ($order->payments()->exists()) {
            throw new OrderCannotBeDeletedException;
        }

        $this->orders->delete($order);
    }


    private function prepareItems(array $items, int $orderId): array
    {
        $data = [];

        foreach ($items as $item) {
            $data[] = [
                'order_id' => $orderId,
                'product_name' => $item->productName,
                'quantity' => $item->quantity,
                'unit_price' => $item->unitPrice,
                'subtotal' => $item->subtotal(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $data;
    }
}
