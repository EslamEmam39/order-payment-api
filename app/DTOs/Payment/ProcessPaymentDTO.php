<?php

namespace App\DTOs\Payment;

use App\Enums\PaymentMethod;

readonly class ProcessPaymentDTO
{
    public function __construct(
        public int $orderId,
        public PaymentMethod $paymentMethod,
    ) {}
}
