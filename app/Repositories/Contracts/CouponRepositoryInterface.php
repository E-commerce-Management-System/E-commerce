<?php

namespace App\Repositories\Contracts;

interface CouponRepositoryInterface extends RepositoryInterface
{
    public function findByCode(string $code);

    public function incrementUsage(int $couponId): void;

    public function decrementUsage(int $couponId): void;

    public function usageCountForCustomer(int $couponId, int $customerId): int;

    public function recordUsage(int $couponId, int $customerId, float $discountAmount, ?int $orderId = null);

    public function findUsageByCouponAndCustomer(int $couponId, int $customerId, ?int $orderId = null);
}