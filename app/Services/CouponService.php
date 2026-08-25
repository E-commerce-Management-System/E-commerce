<?php

namespace App\Services;

use App\Repositories\Contracts\CartRepositoryInterface;
use App\Repositories\Contracts\CouponRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CouponService extends BaseService
{
    protected CouponRepositoryInterface $couponRepository;

    public function __construct(
        CouponRepositoryInterface $repository,
        protected CartRepositoryInterface $cartRepository
    ) {
        parent::__construct($repository);

        $this->couponRepository = $repository;
    }

    /**
     * B12-Step 6/7/8/9 — Validate + Apply coupon to the customer's cart.
     */
    public function applyToCart(int $customerId, string $code)
    {
        $cart = $this->cartRepository->findOrCreateForCustomer($customerId)->load('items');

        if ($cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => ['Your cart is empty.'],
            ]);
        }

        $coupon = $this->couponRepository->findByCode($code);

        if (! $coupon) {
            throw ValidationException::withMessages([
                'code' => ['Invalid coupon code.'],
            ]);
        }

        // B12-Step 7 — Status + Date window (starts_at / expires_at)
        $this->assertActiveAndWithinWindow($coupon);

        $subtotal = (float) $cart->items->sum(fn ($item) => $item->price * $item->quantity);

        if ($subtotal < (float) $coupon->min_order) {
            throw ValidationException::withMessages([
                'code' => ["This coupon requires a minimum order of {$coupon->min_order}."],
            ]);
        }

        // B12-Step 8 — Usage limits (global + per-customer)
        $this->assertUsageAvailable($coupon, $customerId);

        // B12-Step 9 — Discount calculation (reuse CouponType::calculate())
        $discountAmount = $coupon->type->calculate($subtotal, (float) $coupon->value, $coupon->max_discount ? (float) $coupon->max_discount : null);

        return DB::transaction(function () use ($cart, $coupon, $customerId, $discountAmount) {
            $this->cartRepository->update($cart->id, [
                'coupon_code'     => $coupon->code,
                'discount_amount' => $discountAmount,
            ]);

            // Cart-level usage record (order_id is null until checkout completes)
            $existing = $this->couponRepository->findUsageByCouponAndCustomer($coupon->id, $customerId, null);

            if (! $existing) {
                $this->couponRepository->recordUsage($coupon->id, $customerId, $discountAmount, null);
            }

            return $cart->fresh(['items']);
        });
    }

    public function removeFromCart(int $customerId)
    {
        $cart = $this->cartRepository->findOrCreateForCustomer($customerId);

        return $this->cartRepository->update($cart->id, [
            'coupon_code'     => null,
            'discount_amount' => 0,
        ]);
    }

    /**
     * B12-Step 6 (checkout hook) — Called by OrderService when checkout succeeds,
     * to finalize the pending cart-level usage into a confirmed order-level usage.
     */
    public function confirmUsageForOrder(?string $couponCode, int $customerId, int $orderId, float $discountAmount): void
    {
        if (! $couponCode) {
            return;
        }

        $coupon = $this->couponRepository->findByCode($couponCode);

        if (! $coupon) {
            return;
        }

        $usage = $this->couponRepository->findUsageByCouponAndCustomer($coupon->id, $customerId, null);

        if ($usage) {
            $usage->update(['order_id' => $orderId, 'discount_amount' => $discountAmount]);
        } else {
            $this->couponRepository->recordUsage($coupon->id, $customerId, $discountAmount, $orderId);
        }

        $this->couponRepository->incrementUsage($coupon->id);
    }

    protected function assertActiveAndWithinWindow($coupon): void
    {
        if (! $coupon->status) {
            throw ValidationException::withMessages(['code' => ['This coupon is no longer active.']]);
        }

        $now = now();

        if ($coupon->starts_at && $now->lt($coupon->starts_at)) {
            throw ValidationException::withMessages(['code' => ['This coupon is not active yet.']]);
        }

        if ($coupon->expires_at && $now->gt($coupon->expires_at)) {
            throw ValidationException::withMessages(['code' => ['This coupon has expired.']]);
        }
    }

    protected function assertUsageAvailable($coupon, int $customerId): void
    {
        if (! is_null($coupon->max_uses) && $coupon->used_count >= $coupon->max_uses) {
            throw ValidationException::withMessages(['code' => ['This coupon has reached its usage limit.']]);
        }

        $customerUsage = $this->couponRepository->usageCountForCustomer($coupon->id, $customerId);

        if ($customerUsage >= $coupon->max_uses_per_customer) {
            throw ValidationException::withMessages(['code' => ['You have already used this coupon the maximum number of times.']]);
        }
    }
}