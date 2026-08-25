<?php

namespace App\Listeners;

use App\Events\PaymentCompleted;
use App\Mail\PaymentConfirmationMail;
use App\Notifications\PaymentSuccessNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendPaymentCompletedNotifications implements ShouldQueue
{
    public function handle(PaymentCompleted $event): void
    {
        $payment = $event->payment;
        $order = $payment->order;

        $order->customer->notify(new PaymentSuccessNotification($payment));

        Mail::to($order->customer->email)->queue(new PaymentConfirmationMail($payment));
    }
}