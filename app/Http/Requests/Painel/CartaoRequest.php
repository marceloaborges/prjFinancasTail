<?php

namespace App\Http\Requests\Painel;

use Illuminate\Foundation\Http\FormRequest;

class CartaoRequest extends FormRequest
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
        $id = $this->route('cartoes') ?? $this->segment(3);

        return [
            'descricao'         => "required | min:3 | max:50 | unique:cartoes,descricao,{$id},id",
            'dia_fechamento'    => ['required', 'integer', 'between:1,31'],
            'dia_vencimento'    => ['required', 'integer', 'between:1,31'],
            'bandeira_id'       => ['required', 'integer', 'exists:bandeiras,id'],
            'conta_id'          => ['nullable', 'integer', 'exists:contas,id'],
            'numero_cartao'     => ['nullable', 'string', 'max:50'],
            'nome'              => ['nullable', 'string', 'max:100'],
            'validade'          => ['nullable', 'date'],
            'limite'            => ['required', 'regex:/^-?\d{1,3}(\.\d{3})*(,\d{1,2})?$|^-?\d+([.,]\d{1,2})?$/'],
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
            'dia_fechamento' => 'dia de fechamento',
            'dia_vencimento' => 'dia de vencimento',
            'bandeira_id' => 'bandeira',
            'conta_id' => 'conta',
            'numero_cartao' => 'número do cartão',
            'nome' => 'nome impresso',
            'validade' => 'validade',
            'limite' => 'limite',
        ];
    }
}
