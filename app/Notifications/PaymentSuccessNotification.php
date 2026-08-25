<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentSuccessNotification extends Notification
{
    use Queueable;

    public function __construct(protected Payment $payment) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'        => 'payment_success',
            'payment_id'  => $this->payment->id,
            'order_id'    => $this->payment->order_id,
            'amount'      => (float) $this->payment->amount,
            'method'      => $this->payment->method,
            'message'     => "Payment of {$this->payment->amount} for your order was successful.",
        ];
    }
}