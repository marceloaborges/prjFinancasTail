{{-- 1. CAMPOS DO FORMULÁRIO SEARCH --}}
<x-slot:filtros>

    {{-- Filtro por Descrição --}}
    <x-meus-components.input-text 
        name="descricao" 
        label="Descrição do Plano" 
        placeholder="Buscar por descrição..." 
        col="col-span-12 sm:col-span-4" 
        :value="request('descricao')" 
    />

    {{-- Filtro por Situação (Ativo / Inativo) --}}
    <x-meus-components.select
        name="active"
        label="Situação"
        col="col-span-12 sm:col-span-2"
        :value="request('active')"
    >
        <option value="">Todas</option>
        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Ativos</option>
        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inativos</option>
    </x-meus-components.select>

    <div class="col-span-12 md:col-span-2 lg:col-span-2 flex items-center gap-2 self-end">
        <x-meus-components.btn-filter-actions 
            route="painel.plano-contas.index" 
            :params="['descricao', 'active']" 
        />
    </div>

</x-slot:filtros>