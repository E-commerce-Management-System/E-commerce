<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CouponResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                     => $this->id,
            'code'                   => $this->code,
            'type'                   => $this->type,
            'value'                  => (float) $this->value,
            'min_order'              => (float) $this->min_order,
            'max_discount'           => $this->max_discount ? (float) $this->max_discount : null,
            'max_uses'               => $this->max_uses,
            'max_uses_per_customer'  => $this->max_uses_per_customer,
            'used_count'             => $this->used_count,
            'starts_at'              => $this->starts_at,
            'expires_at'             => $this->expires_at,
            'status'                 => (bool) $this->status,
        ];
    }
}