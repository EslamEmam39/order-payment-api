<?php

namespace App\Payment\Contracts;

use App\DTOs\Payment\GatewayResponseDTO;
use App\DTOs\Payment\ProcessPaymentDTO;

interface PaymentGatewayInterface
{
    /**
     * Validate gateway request before processing.
     */
    public function validate(ProcessPaymentDTO $dto): bool;

    /**
     * Process payment.
     */
    public function process(ProcessPaymentDTO $dto): GatewayResponseDTO;

    /**
     * Refund payment.
     */
    public function refund(string $transactionId): bool;
}
