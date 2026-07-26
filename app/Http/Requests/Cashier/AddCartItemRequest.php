<?php

namespace App\Http\Requests\Cashier;

use Illuminate\Foundation\Http\FormRequest;

class AddCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
            'options' => 'nullable|array',
            'options.*.id' => 'required|exists:menu_options,id',
            'options.*.quantity' => 'required|integer|min:1',
        ];
    }
}
