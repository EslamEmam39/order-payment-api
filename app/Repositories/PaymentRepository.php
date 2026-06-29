<?php

namespace App\Repositories;

use App\Interfaces\PaymentRepositoryInterface;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function create(array $data): Payment
    {
        return Payment::query()->create($data);
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Payment::query()
            ->with('order')
            ->latest()
            ->paginate($perPage);
    }

    public function paginateByOrder(
        Order $order,
        int $perPage = 15
    ): LengthAwarePaginator {
        return $order->payments()
            ->latest()
            ->paginate($perPage);
    }
}
