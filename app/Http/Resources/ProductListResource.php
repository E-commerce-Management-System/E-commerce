<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'slug'             => $this->slug,
            'sku'              => $this->sku,
            'price'            => (float) $this->price,
            'sale_price'       => $this->sale_price ? (float) $this->sale_price : null,
            'final_price'      => $this->final_price,
            'discount_percent' => $this->discount_percent,
            'thumbnail'        => resolve_image_url($this->thumbnail),
            'stock'            => $this->stock,
            'in_stock'         => $this->stock > 0,
            'featured'         => (bool) $this->featured,
            'status'           => (bool) $this->status,
            'category_name'    => $this->whenLoaded('category', fn () => $this->category?->name),
            'brand_name'       => $this->whenLoaded('brand', fn () => $this->brand?->name),
        ];
    }
}