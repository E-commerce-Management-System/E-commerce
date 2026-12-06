<?php

use Illuminate\Support\Str;

if (! function_exists('generate_sku')) {
    /**
     * បង្កើត SKU ស្វ័យប្រវត្តិ ឧ. PRD-8F3A2C1B
     */
    function generate_sku(string $prefix = 'PRD'): string
    {
        return strtoupper($prefix.'-'.Str::random(8));
    }
}

if (! function_exists('generate_order_number')) {
    /**
     * បង្កើតលេខ Order ស្វ័យប្រវត្តិ ឧ. ORD-20260812-XXXX
     */
    function generate_order_number(): string
    {
        return 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
    }
}

if (! function_exists('generate_coupon_code')) {
    /**
     * បង្កើត Coupon Code ស្វ័យប្រវត្តិ
     */
    function generate_coupon_code(int $length = 8): string
    {
        return strtoupper(Str::random($length));
    }
}

if (! function_exists('format_currency')) {
    /**
     * Format តម្លៃជា Currency (default USD)
     */
    function format_currency(float $amount, string $currency = 'USD'): string
    {
        return match ($currency) {
            'USD' => '$'.number_format($amount, 2),
            'KHR' => number_format($amount, 0).'៛',
            default => number_format($amount, 2),
        };
    }
if (! function_exists('resolve_image_url')) {
    function resolve_image_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
    }
}
}