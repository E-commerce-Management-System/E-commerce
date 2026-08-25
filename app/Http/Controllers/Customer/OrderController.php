<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $request)
    {
        $orders = $this->orderService->listForCustomer(
            $request->user()->id,
            $request->integer('per_page', 15),
            $request->input('status')
        );

        return $this->successResponse(
            OrderResource::collection($orders)->response()->getData(true),
            'Orders list'
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_address_id' => ['nullable', 'integer', 'exists:customer_addresses,id'],
            'shipping_fee'         => ['nullable', 'numeric', 'min:0'],
            'note'                 => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $order = $this->orderService->checkout(
                $request->user()->id,
                $request->only(['customer_address_id', 'shipping_fee', 'note'])
            );
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new OrderResource($order), 'Order placed successfully', 201);
    }

    public function show(Request $request, int $orderId)
    {
        $order = $this->orderService->findForCustomer($request->user()->id, $orderId);

        if (! $order) {
            return $this->errorResponse('Order not found', 404);
        }

        return $this->successResponse(new OrderResource($order), 'Order detail');
    }

    public function cancel(Request $request, int $orderId)
    {
        try {
            $order = $this->orderService->cancelByCustomer($request->user()->id, $orderId);
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new OrderResource($order), 'Order cancelled');
    }
    
}