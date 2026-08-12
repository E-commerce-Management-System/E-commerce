<?php

namespace App\Models;

use App\Traits\UploadImageTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes, UploadImageTrait;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    /**
     * Relationship: Category has many Products
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Accessor: Full image URL (uses UploadImageTrait::imageUrl)
     */
    protected function imageUrlAttribute(): ?string
    {
        return $this->imageUrl($this->image);
    }

    /**
     * Scope: only active categories
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}