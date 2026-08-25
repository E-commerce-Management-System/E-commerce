<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Models\Product;
use App\Models\User;
use App\Notifications\LowStockNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class CheckLowStockOnOrderCreated implements ShouldQueue
{
    protected int $threshold = 5;

    public function handle(OrderCreated $event): void
    {
        $productIds = $event->order->items->pluck('product_id')->unique();

        $lowStockProducts = Product::whereIn('id', $productIds)
            ->where('stock', '<=', $this->threshold)
            ->get();

        if ($lowStockProducts->isEmpty()) {
            return;
        }

        $admins = User::role('admin')->get();

        foreach ($lowStockProducts as $product) {
            foreach ($admins as $admin) {
                $admin->notify(new LowStockNotification($product));
            }
        }
    }
}