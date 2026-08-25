<?php

namespace App\Http\Requests\Admin;

use App\Enums\CouponType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code'                   => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'type'                   => ['required', new Enum(CouponType::class)],
            'value'                  => ['required', 'numeric', 'min:0'],
            'min_order'              => ['nullable', 'numeric', 'min:0'],
            'max_discount'           => ['nullable', 'numeric', 'min:0'],
            'max_uses'               => ['nullable', 'integer', 'min:1'],
            'max_uses_per_customer'  => ['nullable', 'integer', 'min:1'],
            'starts_at'              => ['nullable', 'date'],
            'expires_at'             => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status'                 => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('code')) {
            $this->merge(['code' => strtoupper($this->code)]);
        }
    }
}