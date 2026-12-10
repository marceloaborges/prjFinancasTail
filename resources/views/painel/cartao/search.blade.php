{{-- 1. CAMPOS DO FORMULÁRIO SEARCH --}}
<x-slot:filtros>

    <x-meus-components.input-text
        name="descricao" 
        label="Pesquisar por Descrição" 
        placeholder="Descrição..."
        col="col-span-12 md:col-span-6 lg:col-span-3"
    />

    <x-meus-components.select 
        name="bandeira_id" 
        label="Bandeira"
        col="col-span-12 md:col-span-6 lg:col-span-2"
    >
        <option value="">Todas</option>
        @foreach($bandeiras as $bandeira)
            <option value="{{ $bandeira->id }}" {{ request('bandeira_id') == $bandeira->id ? 'selected' : '' }}>{{ $bandeira->descricao }}</option>
        @endforeach
    </x-meus-components.select>

    <x-meus-components.select 
        name="conta_id" 
        label="Conta"
        col="col-span-12 md:col-span-6 lg:col-span-2"
    >
        <option value="">Todas</option>
        @foreach($contas as $conta)
            <option value="{{ $conta->id }}" {{ request('conta_id') == $conta->id ? 'selected' : '' }}>{{ $conta->descricao }}</option>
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

    <div class="col-span-12 md:col-span-2 lg:col-span-2 flex items-center gap-2 self-end">
        <x-meus-components.btn-filter-actions 
            route="painel.cartoes.index" 
            :params="['descricao', 'bandeira_id', 'conta_id', 'active']" 
        />
    </div>

</x-slot:filtros>
