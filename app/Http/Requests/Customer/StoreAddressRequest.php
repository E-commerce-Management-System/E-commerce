<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receiver_name'  => ['required', 'string', 'max:100'],
            'receiver_phone' => ['required', 'string', 'max:20'],
            'province'       => ['required', 'string', 'max:100'],
            'district'       => ['required', 'string', 'max:100'],
            'commune'        => ['required', 'string', 'max:100'],
            'village'        => ['required', 'string', 'max:100'],
            'street_address' => ['nullable', 'string', 'max:255'],
            'postal_code'    => ['nullable', 'string', 'max:20'],
            'is_default'     => ['nullable', 'boolean'],
        ];
    }
}