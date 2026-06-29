<?php

namespace App\Payment\Gateways;

use App\DTOs\Payment\GatewayResponseDTO;
use App\DTOs\Payment\ProcessPaymentDTO;
use App\Enums\PaymentStatus;
use App\Payment\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Str;

class PaypalGateway implements PaymentGatewayInterface
{
    public function validate(ProcessPaymentDTO $dto): bool
    {
        return true;
    }

    public function process(ProcessPaymentDTO $dto): GatewayResponseDTO
    {
        return new GatewayResponseDTO(
            transactionId: (string) Str::uuid(),
            status: PaymentStatus::Successful,
            gatewayResponse: [
                'gateway' => 'paypal',
                'message' => 'Paypal payment processed successfully.',
            ],
        );
    }

    public function refund(string $transactionId): bool
    {
        return true;
    }
}
