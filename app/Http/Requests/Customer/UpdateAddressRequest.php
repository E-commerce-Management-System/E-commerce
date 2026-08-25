<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receiver_name'  => ['sometimes', 'required', 'string', 'max:100'],
            'receiver_phone' => ['sometimes', 'required', 'string', 'max:20'],
            'province'       => ['sometimes', 'required', 'string', 'max:100'],
            'district'       => ['sometimes', 'required', 'string', 'max:100'],
            'commune'        => ['sometimes', 'required', 'string', 'max:100'],
            'village'        => ['sometimes', 'required', 'string', 'max:100'],
            'street_address' => ['nullable', 'string', 'max:255'],
            'postal_code'    => ['nullable', 'string', 'max:20'],
            'is_default'     => ['nullable', 'boolean'],
        ];
    }
}