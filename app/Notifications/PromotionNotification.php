<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PromotionNotification extends Notification
{
    use Queueable;

    public function __construct(protected string $title, protected string $message, protected ?string $couponCode = null) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'         => 'promotion',
            'title'        => $this->title,
            'message'      => $this->message,
            'coupon_code'  => $this->couponCode,
        ];
    }
}