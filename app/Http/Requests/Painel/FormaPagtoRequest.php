<?php

namespace App\Http\Requests\Painel;

use Illuminate\Foundation\Http\FormRequest;

class FormaPagtoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('forma_pagtos')
            ?? $this->route('forma_pagto')
            ?? $this->segment(3);

        return [
            'descricao' => "required | min:3 | max:50 | unique:forma_pagtos,descricao,{$id},id",
        ];
    }

    /**
     * Define os nomes amigáveis dos atributos utilizados nas mensagens
     * de validação.
     */
    public function attributes(): array
    {
        return [
            'descricao' => 'descrição',
        ];
    }
}
