<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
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
        $filters = $request->only(['status', 'keyword']);

        $orders = $this->orderService->listAll($request->integer('per_page', 15), $filters);

        return $this->successResponse(
            OrderResource::collection($orders)->response()->getData(true),
            'Orders list'
        );
    }

    public function show(int $id)
    {
        $order = $this->orderService->find($id, ['items', 'customer']);

        if (! $order) {
            return $this->errorResponse('Order not found', 404);
        }

        return $this->successResponse(new OrderResource($order), 'Order detail');
    }

    public function updateStatus(UpdateOrderStatusRequest $request, int $id)
    {
        try {
            $order = $this->orderService->updateStatus($id, $request->validated('status'));
        } catch (ValidationException $e) {
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        }

        return $this->successResponse(new OrderResource($order), 'Order status updated');
    }
}