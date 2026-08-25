<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Jobs\SendOrderEmail;
use App\Notifications\OrderCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendOrderCreatedNotifications implements ShouldQueue
{
    public function handle(OrderCreated $event): void
    {
        $event->order->customer->notify(new OrderCreatedNotification($event->order));

        SendOrderEmail::dispatch($event->order);
    }
}