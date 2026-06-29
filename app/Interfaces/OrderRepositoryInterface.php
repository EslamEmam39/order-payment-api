<?php

namespace App\Interfaces;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function create(array $attributes): Order;

    public function update(Order $order, array $attributes): Order;

    public function delete(Order $order): bool;

    public function findById(int $id): ?Order;

    public function paginate(
        int $perPage = 15,
        ?string $status = null
    ): LengthAwarePaginator;
}
