<?php

namespace App\Http\Requests\Painel;

use Illuminate\Foundation\Http\FormRequest;

class BandeiraRequest extends FormRequest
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
        $id = $this->route('bandeiras') ?? $this->segment(3);

        return [
            'descricao' => "required | min:3 | max:20 | unique:bandeiras,descricao,{$id},id",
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
