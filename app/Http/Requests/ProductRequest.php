<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['nullable', 'decimal:0,2', 'min:0', 'max:999999.99'],
            'image' => ['nullable', 'image', 'max:10240'],
            'allergens' => ['array'],
            'allergens.*' => ['integer', 'exists:allergens,id'],
        ];
    }
}
