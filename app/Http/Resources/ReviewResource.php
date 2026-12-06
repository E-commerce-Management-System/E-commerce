<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'product_id'         => $this->product_id,
            'product'            => $this->whenLoaded('product', fn () => [
                'id'   => $this->product->id,
                'name' => $this->product->name,
                'slug' => $this->product->slug,
            ]),
            'customer'           => [
                'id'   => $this->customer?->id,
                'name' => $this->customer?->name,
            ],
            'rating'             => $this->rating,
            'comment'            => $this->comment,
            'image'              => $this->resolveImageUrl($this->image),
            'verified_purchase'  => (bool) $this->verified_purchase,
            'created_at'         => $this->created_at,
        ];
    }

    protected function resolveImageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
    }
}