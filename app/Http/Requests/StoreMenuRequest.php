<?php

namespace App\Http\Requests;

use App\Enums\MenuIcon;
use App\Enums\MenuType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMenuRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['required', Rule::enum(MenuIcon::class)],
            'type' => ['required', Rule::enum(MenuType::class)],
            'price' => ['nullable', 'required_if:type,'.MenuType::SetMenu->value, 'decimal:0,2', 'min:0', 'max:999999.99'],
            'pdf' => ['required_if:type,'.MenuType::Pdf->value, 'prohibited_unless:type,'.MenuType::Pdf->value, 'file', 'mimes:pdf', 'max:10240'],
        ];
    }
}
