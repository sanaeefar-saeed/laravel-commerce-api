<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_email' => ['required', 'email'],
            'items'          => ['required', 'array', 'min:1'],
            'items.*.sku'    => ['required', 'string', 'exists:products,sku'],
            'items.*.qty'    => ['required', 'integer', 'min:1'],
        ];
    }
}
