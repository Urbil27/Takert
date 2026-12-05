<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductStatusRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'is_visible' => ['sometimes', 'boolean'],
            'is_sold_out' => ['sometimes', 'boolean'],
        ];
    }
}
