<?php

namespace App\Actions\Order;

use App\Interfaces\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetOrdersAction
{
    public function __construct(
        protected OrderRepositoryInterface $repository
    ) {}

    public function execute(
        int $perPage = 15,
        ?string $status = null
    ): LengthAwarePaginator {

        return $this->repository->paginate(
            $perPage,
            $status
        );
    }
}
