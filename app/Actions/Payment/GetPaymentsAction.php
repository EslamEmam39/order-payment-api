<?php

namespace App\Actions\Payment;

use App\Interfaces\PaymentRepositoryInterface;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetPaymentsAction
{
    public function __construct(
        protected PaymentRepositoryInterface $paymentRepository,
    ) {}

    public function execute(
        ?Order $order = null,
        int $perPage = 15
    ): LengthAwarePaginator {
        if ($order) {
            return $this->paymentRepository->paginateByOrder(
                $order,
                $perPage
            );
        }

        return $this->paymentRepository->paginate($perPage);
    }
}
