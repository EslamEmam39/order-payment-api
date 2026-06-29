<?php

namespace App\Http\Requests\Order;

use App\DTOs\Order\OrderItemDTO;
use App\DTOs\Order\UpdateOrderDTO;
use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'status' => ['required', new Enum(OrderStatus::class)],

            'items' => ['required', 'array', 'min:1'],

            'items.*.product_name' => [
                'required',
                'string',
                'max:255',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.unit_price' => [
                'required',
                'numeric',
                'min:0.01',
            ],

        ];
    }

    public function toDto(): UpdateOrderDTO
    {
        $items = [];

        foreach ($this->validated('items') as $item) {

            $items[] = new OrderItemDTO(
                productName: $item['product_name'],
                quantity: $item['quantity'],
                unitPrice: $item['unit_price'],
            );
        }

        return new UpdateOrderDTO(
            status: OrderStatus::from($this->validated('status')),
            items: $items
        );
    }
}
