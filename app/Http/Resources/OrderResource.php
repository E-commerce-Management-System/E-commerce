<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'order_number'     => $this->order_number,
            'status'           => $this->status,
            'status_label'     => \App\Enums\OrderStatus::from($this->status)->label(),
            'items'            => OrderItemResource::collection($this->whenLoaded('items')),
            'shipping_address' => new ShippingAddressResource($this->whenLoaded('shippingAddress')),
            'subtotal'         => (float) $this->subtotal,
            'discount_amount'  => (float) $this->discount_amount,
            'shipping_fee'     => (float) $this->shipping_fee,
            'total'            => (float) $this->total,
            'coupon_code'      => $this->coupon_code,
            'note'             => $this->note,
            'customer'         => new UserResource($this->whenLoaded('customer')),
            'created_at'       => $this->created_at,
        ];
    }
}