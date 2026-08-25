<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Repositories\Contracts\CartRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Notifications\OrderCreatedNotification;
use App\Notifications\ShippingUpdateNotification;
use App\Notifications\LowStockNotification;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\ShippingUpdateMail;
use App\Events\OrderCreated;
use App\Events\OrderShipped;


class OrderService extends BaseService
{
    protected OrderRepositoryInterface $orderRepository;

        public function __construct(
        OrderRepositoryInterface $repository,
        protected CartRepositoryInterface $cartRepository,
        protected ProductRepositoryInterface $productRepository,
        protected CustomerAddressService $addressService,
        protected CouponService $couponService,
        protected ActivityLogService $activityLogService
    ) {
        parent::__construct($repository);

        $this->orderRepository = $repository;
    }


    public function checkout(int $customerId, array $data): Order
    {
        $cart = $this->cartRepository->findOrCreateForCustomer($customerId)->load('items.product');

        if ($cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => ['Your cart is empty.'],
            ]);
        }

        foreach ($cart->items as $item) {
            if (! $item->product || ! $item->product->status) {
                throw ValidationException::withMessages([
                    'cart' => ["Product \"{$item->product?->name}\" is no longer available."],
                ]);
            }

            if ($item->product->stock < $item->quantity) {
                throw ValidationException::withMessages([
                    'cart' => ["Insufficient stock for \"{$item->product->name}\". Only {$item->product->stock} left."],
                ]);
            }
        }

        $address = $this->addressService->resolveForCheckout($customerId, $data['customer_address_id'] ?? null);

        return DB::transaction(function () use ($cart, $customerId, $data, $address) {
            $subtotal = (float) $cart->items->sum(fn ($item) => $item->price * $item->quantity);
            $discountAmount = (float) $cart->discount_amount;
            $shippingFee = (float) ($data['shipping_fee'] ?? 0);
            $total = max(0, $subtotal - $discountAmount + $shippingFee);

            $order = $this->orderRepository->create([
                'order_number'     => generate_order_number(),
                'customer_id'      => $customerId,
                'status'           => OrderStatus::Pending->value,
                'subtotal'         => $subtotal,
                'discount_amount'  => $discountAmount,
                'shipping_fee'     => $shippingFee,
                'total'            => $total,
                'coupon_code'      => $cart->coupon_code,
                'note'             => $data['note'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id'   => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_sku'  => $item->product->sku,
                    'price'        => $item->price,
                    'quantity'     => $item->quantity,
                    'line_total'   => $item->price * $item->quantity,
                ]);

                // ↓↓↓ B14-Step 5 — Low Stock check ត្រូវដាក់ត្រង់នេះ ↓↓↓
                $decremented = $this->productRepository->decrementStock($item->product_id, $item->quantity);

                if (! $decremented) {
                    throw ValidationException::withMessages([
                        'cart' => ["Failed to reserve stock for \"{$item->product->name}\"."],
                    ]);
                }

                $freshProduct = $this->productRepository->find($item->product_id);
                $lowStockThreshold = 5;

                if ($freshProduct->stock <= $lowStockThreshold) {
                    User::role('admin')->get()->each(
                        fn ($admin) => $admin->notify(new LowStockNotification($freshProduct))
                    );
                }
                // ↑↑↑ ចប់ត្រង់នេះ ↑↑↑
            }

            $order->shippingAddress()->create([
                'receiver_name'  => $address->receiver_name,
                'receiver_phone' => $address->receiver_phone,
                'province'       => $address->province,
                'district'       => $address->district,
                'commune'        => $address->commune,
                'village'        => $address->village,
                'street_address' => $address->street_address,
                'postal_code'    => $address->postal_code,
            ]);

            $this->couponService->confirmUsageForOrder(
                $cart->coupon_code,
                $customerId,
                $order->id,
                $discountAmount
            );

            $this->cartRepository->clearItems($cart->id);

            $order->customer->notify(new OrderCreatedNotification($order));
            Mail::to($order->customer->email)->queue(new OrderConfirmationMail($order));
            with:
            event(new OrderCreated($order));

            return $order->load(['items', 'shippingAddress']);
        });
    }

    public function updateStatus(int $orderId, string $newStatus): Order
    {
        $order = $this->orderRepository->find(
            $orderId,
            ['*'],
            ['items', 'customer', 'shippingAddress']
        );

        if (! $order) {
            throw ValidationException::withMessages([
                'order' => ['Order not found.'],
            ]);
        }

        $currentStatus = OrderStatus::from($order->status);
        $targetStatus = OrderStatus::from($newStatus);

        // Check status transition
        if (! $currentStatus->canTransitionTo($targetStatus)) {
            throw ValidationException::withMessages([
                'status' => [
                    "Cannot change status from \"{$currentStatus->label()}\" to \"{$targetStatus->label()}\".",
                ],
            ]);
        }

        return DB::transaction(function () use (
            $order,
            $currentStatus,
            $targetStatus
        ) {

            // Restore product stock when order is cancelled
            if ($targetStatus === OrderStatus::Cancelled) {

                foreach ($order->items as $item) {
                    $this->productRepository->incrementStock(
                        $item->product_id,
                        $item->quantity
                    );
                }
            }

            // Update order status
            $this->orderRepository->update(
                $order->id,
                [
                    'status' => $targetStatus->value,
                ]
            );

            // Activity Log
            $this->activityLogService->log(
                'order_status_changed',
                "Order {$order->order_number} status changed from \"{$currentStatus->label()}\" to \"{$targetStatus->label()}\"",
                $order,
                ['from' => $currentStatus->value, 'to' => $targetStatus->value]
            );

            if (in_array($targetStatus, [\App\Enums\OrderStatus::Shipping, \App\Enums\OrderStatus::Delivered], true)) {
                $order->customer->notify(new ShippingUpdateNotification($order, $targetStatus->label()));
                Mail::to($order->customer->email)->queue(new ShippingUpdateMail($order, $targetStatus->label()));
            }with:
            if (in_array($targetStatus, [\App\Enums\OrderStatus::Shipping, \App\Enums\OrderStatus::Delivered], true)) {
                event(new OrderShipped($order, $targetStatus->label()));
            }

return $order->fresh(['items', 'shippingAddress']);
        });
    }

    public function listForCustomer(int $customerId, int $perPage = 15, ?string $status = null)
    {
        return $this->orderRepository->forCustomer($customerId, $perPage, $status);
    }

    public function findForCustomer(int $customerId, int $orderId)
    {
        $order = $this->orderRepository->find($orderId, ['*'], ['items', 'customer', 'shippingAddress']);

        if (! $order || $order->customer_id !== $customerId) {
            return null;
        }

        return $order;
    }

    public function cancelByCustomer(int $customerId, int $orderId): Order
    {
        $order = $this->findForCustomer($customerId, $orderId);

        if (! $order) {
            throw ValidationException::withMessages(['order' => ['Order not found.']]);
        }

        return $this->updateStatus($order->id, OrderStatus::Cancelled->value);
    }

    public function listAll(int $perPage = 15, array $filters = [])
    {
        return $this->orderRepository->allOrders($perPage, $filters);
    }
}