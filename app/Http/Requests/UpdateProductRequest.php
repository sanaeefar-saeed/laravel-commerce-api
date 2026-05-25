<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')->id ?? null;

        return [
            'sku'         => ['sometimes', 'string', 'max:64', Rule::unique('products', 'sku')->ignore($productId)],
            'name'        => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['sometimes', 'numeric', 'min:0'],
            'qty'         => ['sometimes', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'is_active'   => ['boolean'],
        ];
    }
}
