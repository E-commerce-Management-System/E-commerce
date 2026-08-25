<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\InitiatePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Traits\ApiResponseTrait;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected PaymentService $paymentService,
        protected OrderService $orderService
    ) {}

    public function initiate(InitiatePaymentRequest $request)
    {
        $order = $this->orderService->findForCustomer($request->user()->id, $request->integer('order_id'));

        if (! $order) {
            return $this->errorResponse('Order not found', 404);
        }

        try {
            $payment = $this->paymentService->initiate($order->id, $request->validated('method'));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        // Cash on Delivery: no gateway redirect needed, just confirm
        return $this->successResponse(new PaymentResource($payment), 'Payment initiated', 201);
    }

    public function show(int $orderId)
    {
        $payment = $this->paymentService->findByOrder($orderId);

        if (! $payment) {
            return $this->errorResponse('Payment not found', 404);
        }

        return $this->successResponse(new PaymentResource($payment), 'Payment detail');
    }
}