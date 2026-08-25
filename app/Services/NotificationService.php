<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\PromotionNotification;

class NotificationService
{
    public function listForUser(User $user, int $perPage = 15)
    {
        return $user->notifications()->paginate($perPage);
    }

    public function unreadCountForUser(User $user): int
    {
        return $user->unreadNotifications()->count();
    }

    public function markAsRead(User $user, string $notificationId): bool
    {
        $notification = $user->notifications()->where('id', $notificationId)->first();

        if (! $notification) {
            return false;
        }

        $notification->markAsRead();

        return true;
    }

    public function markAllAsRead(User $user): void
    {
        $user->unreadNotifications->markAsRead();
    }

    public function broadcastPromotion(string $title, string $message, ?string $couponCode = null): int
    {
        $customers = User::role('customer')->get();

        $customers->each(
            fn ($customer) => $customer->notify(new PromotionNotification($title, $message, $couponCode))
        );

        return $customers->count();
    }
}