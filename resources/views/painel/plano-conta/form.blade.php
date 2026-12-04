<x-meus-components.select
    name="plano_conta_classificacao_id"
    label="Classificação"
    x-model="plano_conta_classificacao_id"
    col="col-span-12 md:col-span-6 lg:col-span-3"
    x-effect="if (open) setTimeout(() => $el.focus(), 100)"
>
    <option value="">Selecione...</option>
    @foreach($classificacoes as $classificacao)
        <option value="{{ $classificacao->id }}" {{ old('plano_conta_classificacao_id', $planoConta->plano_conta_classificacao_id ?? '') == $classificacao->id ? 'selected' : '' }}>
            {{ $classificacao->descricao }}
        </option>
    @endforeach
</x-meus-components.select>

<x-meus-components.select
    name="operacao_id"
    label="Operação"
    x-model="operacao_id"
    col="col-span-12 md:col-span-6 lg:col-span-3"
>
    <option value="">Selecione...</option>
    @foreach($operacoes as $operacao)
        <option value="{{ $operacao->id }}" {{ old('operacao_id', $planoConta->operacao_id ?? '') == $operacao->id ? 'selected' : '' }}>
            {{ $operacao->descricao }}
        </option>
    @endforeach
</x-meus-components.select>

<x-meus-components.select
    name="plano_conta_tipo_id"
    label="Tipo"
    x-model="plano_conta_tipo_id"
    col="col-span-12 md:col-span-6 lg:col-span-3"
>
    <option value="">Selecione...</option>
    @foreach($tipos as $tipo)
        <option value="{{ $tipo->id }}" {{ old('plano_conta_tipo_id', $planoConta->plano_conta_tipo_id ?? '') == $tipo->id ? 'selected' : '' }}>
            {{ $tipo->descricao }}
        </option>
    @endforeach
</x-meus-components.select>

<x-meus-components.input-text 
    name="descricao" 
    label="Descrição do Plano" 
    placeholder="Ex: Combustível - Hospedagem - Mercado " 
    col="col-span-12" 
    x-model="descricao"
    min:3
    max:100
    required 
/>

{{-- active --}}
<div class="col-span-12 mt-2">
    <x-meus-components.toggle 
        name="active" 
        label="Plano Ativo?" 
        modelAlpine="active"
    />
</div>