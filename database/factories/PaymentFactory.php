<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),

            'payment_method' => PaymentMethod::CreditCard,

            'status' => PaymentStatus::Successful,

            'amount' => fake()->randomFloat(2, 100, 5000),

            'transaction_id' => Str::uuid(),

            'gateway_response' => [
                'message' => 'Success',
            ],

            'paid_at' => now(),
        ];
    }
}
