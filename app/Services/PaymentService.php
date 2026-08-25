<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Notifications\PaymentSuccessNotification;
use App\Services\ActivityLogService;
use App\Mail\PaymentConfirmationMail;
use Illuminate\Support\Facades\Mail;
use App\Events\PaymentCompleted;
class PaymentService extends BaseService
{
    protected PaymentRepositoryInterface $paymentRepository;

    public function __construct(
    PaymentRepositoryInterface $repository,
    protected OrderRepositoryInterface $orderRepository,
    protected ActivityLogService $activityLogService
    ) {
        parent::__construct($repository);

        $this->paymentRepository = $repository;
    }

    /**
     * B10-Step 4/5 — Initiate a payment for an order
     */
    public function initiate(int $orderId, string $method): \App\Models\Payment
    {
        $order = $this->orderRepository->find($orderId);

        if (! $order) {
            throw ValidationException::withMessages(['order_id' => ['Order not found.']]);
        }

        if ($this->paymentRepository->findByOrder($orderId)) {
            throw ValidationException::withMessages(['order_id' => ['Payment already initiated for this order.']]);
        }

        $paymentMethod = PaymentMethod::from($method);

        return $this->paymentRepository->create([
            'order_id'  => $order->id,
            'method'    => $paymentMethod->value,
            'status'    => PaymentStatus::Pending->value,
            'amount'    => $order->total,
            'reference' => $paymentMethod === PaymentMethod::CashOnDelivery
                ? null
                : 'PAY-'.strtoupper(Str::random(12)),
        ]);
    }

    /**
     * B10-Step 6 — Mark payment as paid (called by webhook / manual confirm / COD on delivery)
     */
    public function markAsPaid(int $paymentId, ?array $meta = null): \App\Models\Payment
    {
        $payment = $this->paymentRepository->find($paymentId);

        if (! $payment) {
            throw ValidationException::withMessages(['payment' => ['Payment not found.']]);
        }

        if ($payment->status === PaymentStatus::Paid->value) {
            return $payment;
        }

        return DB::transaction(function () use ($payment, $meta) {
            $this->paymentRepository->update($payment->id, [
                'status'  => PaymentStatus::Paid->value,
                'paid_at' => now(),
                'meta'    => $meta,
            ]);

            $order = $this->orderRepository->find($payment->order_id);
            $currentStatus = OrderStatus::from($order->status);

            if ($currentStatus->canTransitionTo(OrderStatus::Paid)) {
                $this->orderRepository->update($order->id, ['status' => OrderStatus::Paid->value]);
            }
            $order->customer->notify(new PaymentSuccessNotification($payment));

            Mail::to($order->customer->email)->queue(new PaymentConfirmationMail($payment));
            with:
            event(new PaymentCompleted($payment));

            $this->activityLogService->log('payment_marked_paid', "Payment #{$payment->id} marked as paid", $payment);

            return $payment->fresh();
        });
    }

    public function markAsFailed(int $paymentId, ?array $meta = null): \App\Models\Payment
    {
        $payment = $this->paymentRepository->find($paymentId);

        if (! $payment) {
            throw ValidationException::withMessages(['payment' => ['Payment not found.']]);
        }

        $this->paymentRepository->update($payment->id, [
            'status' => PaymentStatus::Failed->value,
            'meta'   => $meta,
        ]);
        $this->activityLogService->log('payment_marked_failed', "Payment #{$payment->id} marked as failed", $payment, $meta);

        return $payment->fresh();
    }

    /**
     * B10-Step 6 — Refund a paid payment
     */
    public function refund(int $paymentId): \App\Models\Payment
    {
        $payment = $this->paymentRepository->find($paymentId);

        if (! $payment) {
            throw ValidationException::withMessages(['payment' => ['Payment not found.']]);
        }

        if ($payment->status !== PaymentStatus::Paid->value) {
            throw ValidationException::withMessages(['payment' => ['Only paid payments can be refunded.']]);
        }

        $this->paymentRepository->update($payment->id, [
            'status' => PaymentStatus::Refunded->value,
        ]);
        $this->activityLogService->log('payment_refunded', "Payment #{$payment->id} refunded", $payment);

        return $payment->fresh();
    }

    public function findByOrder(int $orderId)
    {
        return $this->paymentRepository->findByOrder($orderId);
    }
}