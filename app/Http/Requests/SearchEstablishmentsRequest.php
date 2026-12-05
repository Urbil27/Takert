<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchEstablishmentsRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'province_id' => ['required', 'integer', 'min:1'],
            'municipality_id' => ['required', 'integer', 'min:1'],
        ];
    }
}
