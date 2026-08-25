<?php

namespace App\Providers;

use App\Events\OrderCreated;
use App\Events\OrderShipped;
use App\Events\PaymentCompleted;
use App\Listeners\CheckLowStockOnOrderCreated;
use App\Listeners\SendOrderCreatedNotifications;
use App\Listeners\SendOrderShippedNotifications;
use App\Listeners\SendPaymentCompletedNotifications;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        OrderCreated::class => [
            SendOrderCreatedNotifications::class,
            CheckLowStockOnOrderCreated::class,
        ],
        PaymentCompleted::class => [
            SendPaymentCompletedNotifications::class,
        ],
        OrderShipped::class => [
            SendOrderShippedNotifications::class,
        ],
    ];

    public function boot(): void {}
}