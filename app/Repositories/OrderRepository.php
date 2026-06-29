<?php

namespace App\Repositories;

use App\Interfaces\OrderRepositoryInterface;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(array $attributes): Order
    {
        return Order::create($attributes);
    }

    public function update(Order $order, array $attributes): Order
    {
        $order->update($attributes);

        return $order->refresh();
    }

    public function delete(Order $order): bool
    {
        return $order->delete();
    }

    public function findById(int $id): ?Order
    {
        return Order::query()
            ->with($this->relations())
            ->findOrFail($id);
    }

    private function relations(): array
    {
        return [
            'items',
            'payments',
        ];
    }

    public function paginate(
        int $perPage = 15,
        ?string $status = null
    ): LengthAwarePaginator {

        return Order::query()
            ->when(
                $status,
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate($perPage);
    }
}
