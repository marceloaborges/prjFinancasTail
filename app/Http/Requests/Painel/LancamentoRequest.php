<?php

namespace App\Http\Requests\Painel;

use Illuminate\Foundation\Http\FormRequest;

class LancamentoRequest extends FormRequest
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
            'forma_pagto_id'    => ['required', 'integer', 'exists:forma_pagtos,id'],
            'cartao_id'         => ['nullable', 'integer', 'exists:cartoes,id'],
            'plano_conta_id'    => ['required', 'integer', 'exists:plano_contas,id'],
            'conta_id'          => ['required', 'integer', 'exists:contas,id'],
            'participante_id'   => ['required', 'integer', 'exists:participantes,id'],
            'data_operacao'     => ['required', 'date'],
            'data_vencimento'   => ['required', 'date'],
            'data_pagamento'    => ['nullable', 'date'],
            'descricao'         => ['required', 'string', 'max:255'],
            'valor'             => ['required', 'regex:/^-?\d{1,3}(\.\d{3})*(,\d{1,2})?$|^-?\d+([.,]\d{1,2})?$/'],
            'desconto'          => ['nullable', 'regex:/^-?\d{1,3}(\.\d{3})*(,\d{1,2})?$|^-?\d+([.,]\d{1,2})?$/'],
            'acrescimo'         => ['nullable', 'regex:/^-?\d{1,3}(\.\d{3})*(,\d{1,2})?$|^-?\d+([.,]\d{1,2})?$/'],
            'valor_realizado'   => ['required', 'regex:/^-?\d{1,3}(\.\d{3})*(,\d{1,2})?$|^-?\d+([.,]\d{1,2})?$/'],
            'observacao'        => ['nullable', 'string'],
            'consolidada'       => ['nullable', 'boolean'],
            'numero_parcela'    => ['required', 'integer', 'min:1'],
            'total_parcelas'    => ['required', 'integer', 'min:1', 'gte:numero_parcela'],
        ];
    }

    /**
     * Define os nomes amigáveis dos atributos utilizados nas mensagens
     * de validação.
     */
    public function attributes(): array
    {
        return [
            'forma_pagto_id'    => 'forma de pagamento',
            'cartao_id'         => 'cartão',
            'plano_conta_id'    => 'plano de conta',
            'conta_id'          => 'conta',
            'participante_id'   => 'participante',
            'data_operacao'     => 'data da operação',
            'data_vencimento'   => 'data de vencimento',
            'data_pagamento'    => 'data de pagamento',
            'descricao'         => 'descrição',
            'valor'             => 'valor',
            'desconto'          => 'desconto',
            'acrescimo'         => 'acréscimo',
            'valor_realizado'   => 'valor realizado',
            'observacao'        => 'observação',
            'consolidada'       => 'consolidada',
            'numero_parcela'    => 'número da parcela',
            'total_parcelas'    => 'total de parcelas',
        ];
    }
}
