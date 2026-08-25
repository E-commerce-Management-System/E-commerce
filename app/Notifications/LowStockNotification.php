<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification
{
    use Queueable;

    public function __construct(protected Product $product) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'        => 'low_stock',
            'product_id'  => $this->product->id,
            'product_name'=> $this->product->name,
            'stock'       => $this->product->stock,
            'message'     => "Product \"{$this->product->name}\" is low on stock ({$this->product->stock} left).",
        ];
    }
}