<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSecretariaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome'      => 'required|string|max:255|unique:secretarias',
            'email'     => 'required|string|email|max:255|unique:secretarias',
            'telefone'  => 'nullable|string|max:255',
            'municipio' => 'nullable|string|max:255',
            'estado'    => 'nullable|string|max:255',
            'bairro'    => 'nullable|string|max:255',
            'endereco'  => 'required|string|max:255',
            'cep'       => 'required|string|max:255',
            'numero'    => 'nullable|max:255',
            'password'  => 'required|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required'      => 'O campo Nome é obrigatório.',
            'nome.string'        => 'O campo Nome deve ser um texto.',
            'nome.max'           => 'O campo Nome não pode ter mais de :max caracteres.',
            'nome.unique'        => 'Já existe uma secretaria com este nome.',

            'email.required'     => 'O campo E-mail é obrigatório.',
            'email.string'       => 'O campo E-mail deve ser um texto.',
            'email.email'        => 'O campo E-mail deve ser um endereço válido.',
            'email.max'          => 'O campo E-mail não pode ter mais de :max caracteres.',
            'email.unique'       => 'Já existe uma secretaria com este e-mail.',

            'telefone.string'    => 'O campo Telefone deve ser um texto.',
            'telefone.max'       => 'O campo Telefone não pode ter mais de :max caracteres.',

            'municipio.string'   => 'O campo Município deve ser um texto.',
            'municipio.max'      => 'O campo Município não pode ter mais de :max caracteres.',

            'estado.string'      => 'O campo Estado deve ser um texto.',
            'estado.max'         => 'O campo Estado não pode ter mais de :max caracteres.',

            'bairro.string'      => 'O campo Bairro deve ser um texto.',
            'bairro.max'         => 'O campo Bairro não pode ter mais de :max caracteres.',

            'endereco.required'  => 'O campo Endereço é obrigatório.',
            'endereco.string'    => 'O campo Endereço deve ser um texto.',
            'endereco.max'       => 'O campo Endereço não pode ter mais de :max caracteres.',

            'cep.required'       => 'O campo CEP é obrigatório.',
            'cep.string'         => 'O campo CEP deve ser um texto.',
            'cep.max'            => 'O campo CEP não pode ter mais de :max caracteres.',

            'numero.max'         => 'O campo Número não pode ter mais de :max caracteres.',

            'password.required'  => 'O campo Senha é obrigatório.',
            'password.min'       => 'A senha deve ter no mínimo :min caracteres.',
        ];
    }
}
