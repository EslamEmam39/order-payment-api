<?php

namespace App\DTOs\Payment;

use App\Enums\PaymentStatus;

readonly class GatewayResponseDTO
{
    public function __construct(
        public string $transactionId,
        public PaymentStatus $status,
        public array $gatewayResponse,
    ) {}
}
