<?php

namespace App\Http\Requests\Cashier;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
            'note' => 'nullable|string',
            'options' => 'nullable|array',
            'options.*.id' => 'required|exists:menu_options,id',
            'options.*.quantity' => 'required|integer|min:1',
        ];
    }
}
