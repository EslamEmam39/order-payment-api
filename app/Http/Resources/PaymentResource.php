<?php

namespace App\Http\Resources;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Payment
 */
class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'payment_id' => $this->id,

            'order' => [
                'id' => $this->order->id,
                'status' => $this->order->status->value,
                'total' => $this->order->total,
            ],

            'payment_method' => $this->payment_method->value,

            'status' => $this->status->value,

            'amount' => $this->amount,

            'transaction_id' => $this->transaction_id,

            'gateway_response' => $this->gateway_response,

            'paid_at' => $this->paid_at,

            'created_at' => $this->created_at,
        ];
    }
}
