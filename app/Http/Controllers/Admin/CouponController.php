<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCouponRequest;
use App\Http\Requests\Admin\UpdateCouponRequest;
use App\Http\Resources\CouponResource;
use App\Services\CouponService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected CouponService $couponService
    ) {}

    public function index(Request $request)
    {
        $coupons = $this->couponService->paginate($request->integer('per_page', 15));

        return $this->successResponse(
            CouponResource::collection($coupons)->response()->getData(true),
            'Coupon list'
        );
    }

    public function store(StoreCouponRequest $request)
    {
        $coupon = $this->couponService->create($request->validated());

        return $this->successResponse(new CouponResource($coupon), 'Coupon created', 201);
    }

    public function show(int $id)
    {
        $coupon = $this->couponService->find($id);

        if (! $coupon) {
            return $this->errorResponse('Coupon not found', 404);
        }

        return $this->successResponse(new CouponResource($coupon), 'Coupon detail');
    }

    public function update(UpdateCouponRequest $request, int $id)
    {
        $coupon = $this->couponService->update($id, $request->validated());

        return $this->successResponse(new CouponResource($coupon), 'Coupon updated');
    }

    public function destroy(int $id)
    {
        $this->couponService->delete($id);

        return $this->successResponse(null, 'Coupon deleted');
    }
}