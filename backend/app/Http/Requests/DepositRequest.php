<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'regex:/^\d+(\.\d{1,2})?$/', 'gt:0'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'Informe o valor do depósito.',
            'amount.regex' => 'O valor deve estar no formato 0.00.',
            'amount.gt' => 'O valor deve ser maior que zero.',
        ];
    }
}
