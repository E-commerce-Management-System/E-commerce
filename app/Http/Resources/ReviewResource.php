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
            'customer'           => [
                'id'   => $this->customer?->id,
                'name' => $this->customer?->name,
            ],
            'rating'             => $this->rating,
            'comment'            => $this->comment,
            'image'              => $this->image ? asset('storage/'.$this->image) : null,
            'verified_purchase'  => (bool) $this->verified_purchase,
            'created_at'         => $this->created_at,
        ];
    }
}