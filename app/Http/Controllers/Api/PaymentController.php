<?php

namespace App\Http\Controllers\Api;

use App\Actions\Payment\GetPaymentsAction;
use App\Actions\Payment\ProcessPaymentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\ProcessPaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    public function index(Request $request, GetPaymentsAction $action): JsonResponse
    {

        $payments = $action->execute(order: null, perPage: $request->integer('per_page', 15));

        return ApiResponse::paginated(
            $payments,
            PaymentResource::collection($payments),
            'Payment retrieved successfully.'
        );
    }

    public function store(ProcessPaymentRequest $request, ProcessPaymentAction $action): JsonResponse
    {
        $payment = $action->execute($request->toDto());

        return ApiResponse::success(
            new PaymentResource($payment),
            'Payment processed successfully.',
            Response::HTTP_CREATED
        );
    }

    public function orderPayments(Order $order, Request $request, GetPaymentsAction $action): JsonResponse
    {
        $payments = $action->execute(order: $order, perPage: $request->integer('per_page', 15));

        return ApiResponse::paginated(
            $payments,
            PaymentResource::collection($payments),
            'Payment retrieved successfully.'
        );
    }
}
