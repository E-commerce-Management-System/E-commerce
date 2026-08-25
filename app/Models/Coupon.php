<?php

namespace App\Models;

use App\Enums\CouponType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order',
        'max_discount',
        'max_uses',
        'max_uses_per_customer',
        'used_count',
        'starts_at',
        'expires_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'type'         => CouponType::class,
            'value'        => 'decimal:2',
            'min_order'    => 'decimal:2',
            'max_discount' => 'decimal:2',
            'starts_at'    => 'datetime',
            'expires_at'   => 'datetime',
            'status'       => 'boolean',
        ];
    }

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }
}