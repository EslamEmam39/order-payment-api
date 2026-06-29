<?php

namespace App\Http\Requests\Payment;

use App\DTOs\Payment\ProcessPaymentDTO;
use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ProcessPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id' => [
                'required',
                'exists:orders,id',
            ],

            'payment_method' => [
                'required',
                new Enum(PaymentMethod::class),
            ],
        ];
    }

    public function toDto(): ProcessPaymentDTO
    {
        return new ProcessPaymentDTO(
            orderId: $this->integer('order_id'),
            paymentMethod: PaymentMethod::from($this->string('payment_method')->toString())
        );
    }
}
