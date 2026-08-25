<?php

namespace App\Repositories;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Repositories\Contracts\CouponRepositoryInterface;

class CouponRepository extends BaseRepository implements CouponRepositoryInterface
{
    public function __construct(Coupon $model)
    {
        parent::__construct($model);
    }

    public function findByCode(string $code)
    {
        return $this->model->where('code', $code)->first();
    }

    public function incrementUsage(int $couponId): void
    {
        $this->model->where('id', $couponId)->increment('used_count');
    }

    public function decrementUsage(int $couponId): void
    {
        $this->model->where('id', $couponId)->where('used_count', '>', 0)->decrement('used_count');
    }

    public function usageCountForCustomer(int $couponId, int $customerId): int
    {
        return CouponUsage::where('coupon_id', $couponId)
            ->where('customer_id', $customerId)
            ->count();
    }

    public function recordUsage(int $couponId, int $customerId, float $discountAmount, ?int $orderId = null)
    {
        return CouponUsage::create([
            'coupon_id'        => $couponId,
            'customer_id'      => $customerId,
            'order_id'         => $orderId,
            'discount_amount'  => $discountAmount,
        ]);
    }

    public function findUsageByCouponAndCustomer(int $couponId, int $customerId, ?int $orderId = null)
    {
        return CouponUsage::where('coupon_id', $couponId)
            ->where('customer_id', $customerId)
            ->when(is_null($orderId), fn ($q) => $q->whereNull('order_id'))
            ->latest()
            ->first();
    }
}