<?php

namespace App\Http\Requests\Painel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ParticipanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $digits = fn ($value) => ($value === null || $value === '') ? null : preg_replace('/\D/', '', (string) $value);

        $this->merge([
            'documento' => $digits($this->documento),
            'telefone'  => $digits($this->telefone),
            'cep'       => $digits($this->cep),
            'nome'      => is_string($this->nome) ? trim($this->nome) : $this->nome,
            'email'     => is_string($this->email) ? trim($this->email) : $this->email,
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('participante') ?? $this->route('participantes') ?? $this->segment(3);

        return [
            'nome'        => ['required', 'string', 'min:3', 'max:100', Rule::unique('participantes', 'nome')->ignore($id)],
            'documento'   => ['nullable', 'string', 'max:14', Rule::unique('participantes', 'documento')->ignore($id)],
            'telefone'    => ['nullable', 'string', 'max:11'],
            'email'       => ['nullable', 'email', 'max:255'],
            'cep'         => ['nullable', 'string', 'max:8'],
            'logradouro'  => ['nullable', 'string', 'max:255'],
            'numero'      => ['nullable', 'string', 'max:20'],
            'complemento' => ['nullable', 'string', 'max:100'],
            'bairro'      => ['nullable', 'string', 'max:100'],
            'cidade_id'   => ['nullable', 'integer', 'exists:cidades,id'],
            'observacao'  => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nome'        => 'nome',
            'documento'   => 'documento',
            'telefone'    => 'telefone',
            'email'       => 'e-mail',
            'cep'         => 'CEP',
            'logradouro'  => 'logradouro',
            'numero'      => 'número',
            'complemento' => 'complemento',
            'bairro'      => 'bairro',
            'cidade_id'   => 'cidade',
            'observacao'  => 'observação',
        ];
    }
}
