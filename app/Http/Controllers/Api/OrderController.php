<?php

namespace App\Http\Controllers\Api;

use App\Actions\Order\CreateOrderAction;
use App\Actions\Order\DeleteOrderAction;
use App\Actions\Order\GetOrdersAction;
use App\Actions\Order\ShowOrderAction;
use App\Actions\Order\UpdateOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    public function index(Request $request, GetOrdersAction $action): JsonResponse
    {
        $orders = $action->execute(
            perPage: $request->integer('per_page', 15),
            status: $request->string('status')->toString() ?: null,
        );

        return ApiResponse::paginated($orders, OrderResource::collection($orders), 'Order retrieved successfully.');
    }

    public function store(CreateOrderRequest $request, CreateOrderAction $action): JsonResponse
    {
        $order = $action->execute($request->toDto());

        return ApiResponse::success(new OrderResource($order), 'Order created successfully.', Response::HTTP_CREATED);
    }

    public function show(Order $order, ShowOrderAction $action): JsonResponse
    {
        return ApiResponse::success(
            new OrderResource($action->execute($order)),
            'Order retrieved successfully.'
        );
    }

    public function update(UpdateOrderRequest $request, Order $order, UpdateOrderAction $action): JsonResponse
    {
        $order = $action->execute($order, $request->toDto());

        return ApiResponse::success(new OrderResource($order), 'Order updated successfully.');
    }

    public function destroy(Order $order, DeleteOrderAction $action): JsonResponse
    {
        $action->execute($order);

        return ApiResponse::deleted('Order deleted successfully.');
    }
}
