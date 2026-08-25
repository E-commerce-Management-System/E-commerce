<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShippingUpdateNotification extends Notification
{
    use Queueable;

    public function __construct(protected Order $order, protected string $status) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'          => 'shipping_update',
            'order_id'      => $this->order->id,
            'order_number'  => $this->order->order_number,
            'status'        => $this->status,
            'message'       => "Your order {$this->order->order_number} is now \"{$this->status}\".",
        ];
    }
}