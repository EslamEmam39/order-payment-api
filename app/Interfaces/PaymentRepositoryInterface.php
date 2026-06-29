<?php

namespace App\Interfaces;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PaymentRepositoryInterface
{
    public function create(array $data): Payment;

    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function paginateByOrder(Order $order, int $perPage = 15): LengthAwarePaginator;
}
