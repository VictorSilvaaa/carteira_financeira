<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class TransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'recipient_email' => ['required', 'email', 'exists:users,email'],
            'amount' => ['required', 'regex:/^\d+(\.\d{1,2})?$/', 'gt:0'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->user() && $this->input('recipient_email') === $this->user()->email) {
                $validator->errors()->add('recipient_email', 'Não é permitido transferir para o próprio e-mail.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'recipient_email.required' => 'Informe o e-mail do destinatário.',
            'recipient_email.email' => 'Informe um e-mail válido.',
            'recipient_email.exists' => 'Destinatário não encontrado.',
            'amount.required' => 'Informe o valor da transferência.',
            'amount.regex' => 'O valor deve estar no formato 0.00.',
            'amount.gt' => 'O valor deve ser maior que zero.',
        ];
    }
}
