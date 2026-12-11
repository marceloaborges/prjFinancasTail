{{-- 1. CAMPOS DO FORMULÁRIO SEARCH --}}
<x-slot:filtros>

    <x-meus-components.input-text
        name="codigo" 
        label="Código" 
        placeholder="Código..."
        col="col-span-12 md:col-span-4 lg:col-span-2"
    />

    <x-meus-components.input-text
        name="descricao" 
        label="Pesquisar por Descrição" 
        placeholder="Descrição..."
        col="col-span-12 md:col-span-8 lg:col-span-4"
    />

    <x-meus-components.select 
        name="active" 
        label="Situação"
        col="col-span-12 md:col-span-6 lg:col-span-2"
    >
        <option value="">Todos</option>
        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Somente Ativos</option>
        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Somente Inativos</option>
    </x-meus-components.select>

    <div class="col-span-12 md:col-span-6 lg:col-span-2 flex items-center gap-2 self-end">
        <x-meus-components.btn-filter-actions 
            route="painel.bancos.index" 
            :params="['codigo', 'descricao', 'active']" 
        />
    </div>

</x-slot:filtros>
