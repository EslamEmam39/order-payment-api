<?php

namespace App\Services;

use App\DTOs\Payment\ProcessPaymentDTO;
use App\Enums\OrderStatus;
use App\Exceptions\OrderNotConfirmedException;
use App\Interfaces\OrderRepositoryInterface;
use App\Interfaces\PaymentRepositoryInterface;
use App\Models\Payment;
use App\Payment\Factory\PaymentFactory;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        protected PaymentRepositoryInterface $paymentRepository,
        protected OrderRepositoryInterface $orderRepository,
        protected PaymentFactory $paymentFactory,
    ) {}

    public function process(ProcessPaymentDTO $dto): Payment
    {
        return DB::transaction(function () use ($dto): Payment {

            $order = $this->orderRepository->findById($dto->orderId);

            if ($order->status !== OrderStatus::Confirmed) {
                throw new OrderNotConfirmedException;
            }

            $gateway = $this->paymentFactory->make($dto->paymentMethod);

            $gateway->validate($dto);

            $response = $gateway->process($dto);

            return $this->paymentRepository->create([
                'order_id' => $order->id,
                'payment_method' => $dto->paymentMethod,
                'status' => $response->status,
                'amount' => $order->total,
                'transaction_id' => $response->transactionId,
                'gateway_response' => $response->gatewayResponse,
                'paid_at' => now(),
            ]);
        });
    }
}
