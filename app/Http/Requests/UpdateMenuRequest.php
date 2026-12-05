<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Partial update: each form in the menu editor sends only the fields it
 * changes (name, one of the notes, or the publication flag).
 */
class UpdateMenuRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'price' => ['sometimes', 'nullable', 'decimal:0,2', 'min:0', 'max:999999.99'],
            'header_note' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'footer_note' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
