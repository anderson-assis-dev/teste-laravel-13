<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clienteId = $this->route('cliente');

        return [
            'nome'     => ['sometimes', 'required', 'string', 'max:255'],
            'email'    => ['sometimes', 'required', 'email', 'max:255', "unique:clientes,email,{$clienteId}"],
            'telefone' => ['sometimes', 'required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required'     => 'O campo nome é obrigatório.',
            'email.required'    => 'O campo email é obrigatório.',
            'email.email'       => 'Informe um endereço de e-mail válido.',
            'email.unique'      => 'Este e-mail já está em uso.',
            'telefone.required' => 'O campo telefone é obrigatório.',
        ];
    }
}
