<x-slot:filtros>

    <x-meus-components.input-text
        name="nome" 
        label="Nome" 
        placeholder="Pesquisar por nome..."
        col="col-span-12 md:col-span-6 lg:col-span-4"
        value="{{ $filter['nome'] ?? '' }}"
    />

    <x-meus-components.input-text
        name="documento" 
        label="Documento" 
        placeholder="CPF/CNPJ..."
        col="col-span-12 md:col-span-6 lg:col-span-3"
        value="{{ $filter['documento'] ?? '' }}"
    />

    <x-meus-components.input-text
        name="email" 
        label="E-mail" 
        placeholder="E-mail..."
        col="col-span-12 md:col-span-6 lg:col-span-3"
        value="{{ $filter['email'] ?? '' }}"
    />

    <x-meus-components.select 
        name="cidade_id" 
        label="Cidade"
        col="col-span-12 md:col-span-6 lg:col-span-2"
    >
        <option value="">Todas</option>
        @foreach($cidades as $cidade)
            <option value="{{ $cidade->id }}" {{ ($filter['cidade_id'] ?? '') == $cidade->id ? 'selected' : '' }}>
                {{ $cidade->nome }}
            </option>
        @endforeach
    </x-meus-components.select>

    <div class="col-span-12 md:col-span-12 lg:col-span-12 flex items-center gap-2">
        <x-meus-components.btn-filter-actions 
            route="painel.participantes.index" 
            :params="['nome', 'documento', 'email', 'cidade_id']" 
        />
    </div>

</x-slot:filtros>
