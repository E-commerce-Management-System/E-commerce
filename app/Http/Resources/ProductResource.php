<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'sku'               => $this->sku,
            'name'              => $this->name,
            'slug'              => $this->slug,
            'description'       => $this->description,
            'price'             => (float) $this->price,
            'sale_price'        => $this->sale_price ? (float) $this->sale_price : null,
            'final_price'       => $this->final_price,
            'discount_percent'  => $this->discount_percent,
            'stock'             => $this->stock,
            'in_stock'          => $this->stock > 0,
            'thumbnail'         => $this->imageUrl($this->thumbnail),
            'images'            => ProductImageResource::collection($this->whenLoaded('images')),
            'featured'          => (bool) $this->featured,
            'status'            => (bool) $this->status,
            'category'          => new CategoryResource($this->whenLoaded('category')),
            'brand'             => new BrandResource($this->whenLoaded('brand')),
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
            'rating_avg'   => (float) $this->rating_avg,
            'rating_count' => $this->rating_count,
        ];
    }
}