<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\User;
use App\Policies\OrderPolicy;
use App\Policies\UserPolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
         * Policies
         */
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);

        /*
         * Password reset URL
         *
         * Send the user to the React/Vite frontend,
         * not the Laravel backend.
         */
        ResetPassword::createUrlUsing(function ($notifiable, string $token) {
            $email = urlencode(
                $notifiable->getEmailForPasswordReset()
            );

            return 'http://localhost:5173/reset-password'
                . '?token=' . $token
                . '&email=' . $email;
        });

        /*
         * Rate limiting
         */
        RateLimiter::for('auth', function ($request) {
            return Limit::perMinute(5)
                ->by($request->ip());
        });

        RateLimiter::for('checkout', function ($request) {
            return Limit::perMinute(10)
                ->by(
                    $request->user()?->id
                    ?: $request->ip()
                );
        });

        RateLimiter::for('api', function ($request) {
            return Limit::perMinute(60)
                ->by(
                    $request->user()?->id
                    ?: $request->ip()
                );
        });
    }
}