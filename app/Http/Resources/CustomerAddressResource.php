<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerAddressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'receiver_name'  => $this->receiver_name,
            'receiver_phone' => $this->receiver_phone,
            'province'       => $this->province,
            'district'       => $this->district,
            'commune'        => $this->commune,
            'village'        => $this->village,
            'street_address' => $this->street_address,
            'postal_code'    => $this->postal_code,
            'is_default'     => (bool) $this->is_default,
        ];
    }
}