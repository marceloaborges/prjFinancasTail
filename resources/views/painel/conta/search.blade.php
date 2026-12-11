{{-- 1. CAMPOS DO FORMULÁRIO SEARCH --}}
<x-slot:filtros>

    <x-meus-components.input-text
        name="descricao" 
        label="Pesquisar por Descrição" 
        placeholder="Descrição..."
        col="col-span-12 md:col-span-6 lg:col-span-3"
    />

    <x-meus-components.select 
        name="conta_tipo_id" 
        label="Tipo"
        col="col-span-12 md:col-span-6 lg:col-span-2"
    >
        <option value="">Todos</option>
        @foreach($tipos as $tipo)
            <option value="{{ $tipo->id }}" {{ request('conta_tipo_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->descricao }}</option>
        @endforeach
    </x-meus-components.select>

    <x-meus-components.select 
        name="banco_id" 
        label="Banco"
        col="col-span-12 md:col-span-6 lg:col-span-2"
    >
        <option value="">Todos</option>
        @foreach($bancos as $banco)
            <option value="{{ $banco->id }}" {{ request('banco_id') == $banco->id ? 'selected' : '' }}>{{ $banco->descricao }}</option>
        @endforeach
    </x-meus-components.select>

    <x-meus-components.select 
        name="active" 
        label="Situação"
        col="col-span-12 md:col-span-6 lg:col-span-2"
    >
        <option value="">Todos</option>
        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Somente Ativos</option>
        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Somente Inativos</option>
    </x-meus-components.select>

    <div class="col-span-12 md:col-span-6 lg:col-span-3 flex items-center gap-2 self-end">
        <x-meus-components.btn-filter-actions 
            route="painel.contas.index" 
            :params="['descricao', 'agencia', 'conta', 'conta_tipo_id', 'banco_id', 'active']" 
        />
    </div>

</x-slot:filtros>
