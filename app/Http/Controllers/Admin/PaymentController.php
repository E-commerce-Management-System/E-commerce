<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Services\PaymentService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function markPaid(Request $request, int $id)
    {
        try {
            $payment = $this->paymentService->markAsPaid($id, $request->input('meta'));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new PaymentResource($payment), 'Payment marked as paid');
    }

    public function markFailed(Request $request, int $id)
    {
        try {
            $payment = $this->paymentService->markAsFailed($id, $request->input('meta'));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new PaymentResource($payment), 'Payment marked as failed');
    }

    public function refund(int $id)
    {
        try {
            $payment = $this->paymentService->refund($id);
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new PaymentResource($payment), 'Payment refunded');
    }
}