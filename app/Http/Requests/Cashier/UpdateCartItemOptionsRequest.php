<?php

namespace App\Http\Requests\Cashier;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemOptionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'options' => 'required|array',
            'options.*.id' => 'required|exists:menu_options,id',
            'options.*.quantity' => 'required|integer|min:1',
        ];
    }
}
