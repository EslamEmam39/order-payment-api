<?php

namespace App\Actions\Payment;

use App\DTOs\Payment\ProcessPaymentDTO;
use App\Models\Payment;
use App\Services\PaymentService;

class ProcessPaymentAction
{
    public function __construct(
        protected PaymentService $paymentService,
    ) {}

    public function execute(ProcessPaymentDTO $dto): Payment
    {
        return $this->paymentService->process($dto);
    }
}
