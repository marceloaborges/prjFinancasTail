<?php

namespace App\Http\Requests\Painel;

use Illuminate\Foundation\Http\FormRequest;

class PlanoContaRequest extends FormRequest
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
        $id = $this->route('plano_contas') ?? $this->segment(3);
        return [
            'plano_conta_tipo_id'           => ['required', 'integer', 'exists:plano_conta_tipos,id'],
            'plano_conta_classificacao_id'  => ['required', 'integer', 'exists:plano_conta_classificacoes,id'],
            'operacao_id'                   => ['required', 'integer', 'exists:operacoes,id'],
            'descricao'                     => "required | min:3 | max:100 | unique:plano_contas,descricao,{$id},id",
        ];
    }


    /**
     * Define os nomes amigáveis dos atributos utilizados nas mensagens
     * de validação.
     *
     * O Laravel utiliza os nomes reais dos campos nas mensagens padrão.
     * Este método permite substituir esses nomes técnicos por descrições
     * mais amigáveis, evitando a necessidade de personalizar manualmente
     * cada mensagem de validação, especialmente para campos relacionados
     * a chaves estrangeiras (FKs).
     *
     * Exemplo:
     * "O campo plano_conta_classificacao_id é obrigatório."
     * passa a ser:
     * "O campo classificação é obrigatório."
     *
     * Os nomes definidos aqui são aplicados automaticamente em todas
     * as regras de validação desses atributos.
     */
    public function attributes(): array
    {
        return [
            'plano_conta_classificacao_id'  => 'classificação',
            'operacao_id'                   => 'operação',
            'plano_conta_tipo_id'           => 'tipo',
            'descricao'                     => 'descrição',
        ];
    }
}
