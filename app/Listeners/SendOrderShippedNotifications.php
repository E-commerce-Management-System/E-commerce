<?php

namespace App\Listeners;

use App\Events\OrderShipped;
use App\Mail\ShippingUpdateMail;
use App\Notifications\ShippingUpdateNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderShippedNotifications implements ShouldQueue
{
    public function handle(OrderShipped $event): void
    {
        $event->order->customer->notify(new ShippingUpdateNotification($event->order, $event->status));

        Mail::to($event->order->customer->email)->queue(new ShippingUpdateMail($event->order, $event->status));
    }
}