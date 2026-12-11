<?php

namespace App\Http\Requests\Painel;

use Illuminate\Foundation\Http\FormRequest;

class ContaRequest extends FormRequest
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
        return [
            'conta_tipo_id' => ['required', 'integer', 'exists:conta_tipos,id'],
            'banco_id'      => ['nullable', 'integer', 'exists:bancos,id'],
            'user_id'       => ['required', 'integer', 'exists:users,id'],
            'agencia'       => ['nullable', 'string', 'max:20'],
            'conta'         => ['nullable', 'string', 'max:20'],
            'descricao'     => ['required', 'string', 'min:3', 'max:50'],
            'saldo_inicial' => ['required', 'regex:/^-?\d{1,3}(\.\d{3})*(,\d{1,2})?$|^-?\d+([.,]\d{1,2})?$/'],
        ];
    }

    /**
     * Define os nomes amigáveis dos atributos utilizados nas mensagens
     * de validação.
     */
    public function attributes(): array
    {
        return [
            'conta_tipo_id' => 'tipo de conta',
            'banco_id'      => 'banco',
            'user_id'       => 'usuário',
            'agencia'       => 'agência',
            'conta'         => 'conta',
            'descricao'     => 'descrição',
            'saldo_inicial' => 'saldo inicial',
        ];
    }
}
