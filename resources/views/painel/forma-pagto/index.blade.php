@extends('layouts.app')

@section('content')

    <x-meus-components.index 
        title="Formas Pagto" 
        id="formas" 
        heightClosed="235px" 
        heightOpened="320px"
        action="{{ route('painel.forma-pagtos.index') }}" 
        method="GET"
    >

        {{-- Create --}}
        @include('painel.forma-pagto.create')

        {{-- Search --}}
        @include('painel.forma-pagto.search')

        {{-- CABEÇALHO DA TABELA --}}
        <x-slot:thead>
            <x-meus-components.th>Descrição</x-meus-components.th>
            <x-meus-components.th class="w-12">Situação</x-meus-components.th>
            <x-meus-components.th class="w-24 text-center">...</x-meus-components.th>
        </x-slot:thead>

        {{-- CORPO DA TABELA --}}
        <x-slot:body>
            @foreach ($formas as $forma)
                <tr>
                    <x-meus-components.td>{{ $forma->descricao }}</x-meus-components.td>
                    <x-meus-components.td class="w-12">
                        @if($forma->active)
                            <x-meus-components.badge color="green">Ativo</x-meus-components.badge>
                        @else
                            <x-meus-components.badge color="red">Inativo</x-meus-components.badge>
                        @endif
                    </x-meus-components.td>
                    {{-- CÉLULA DE AÇÕES - SUPER COMPACTA E DINÂMICA! --}}
                    <x-meus-components.td class="w-24 text-center">
                        <div class="flex items-center justify-center gap-2">                            
                            
                            <button 
                                type="button" 
                                {{-- Dispara o evento 'carregar-edicao-forma-pagto' enviando os dados limpos do objeto --}}
                                @click="$dispatch('carregar-edicao-forma-pagto', { 
                                    id: {{ $forma->id }}, 
                                    descricao: '{{ addslashes($forma->descricao) }}', 
                                    active: {{ $forma->active == 1 ? 'true' : 'false' }} {{-- FORÇA BOOLEANO PURO --}}
                                })"
                                class="text-gray-500 hover:text-blue-600 transition p-1 cursor-pointer"
                                title="Editar Forma Pagto"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 20h9"></path>
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                </svg>
                            </button>

                            {{-- COMPONENTE NOVO: EXCLUIR DINÂMICO --}}
                            <x-meus-components.icon-excluir 
                                :id="$forma->id" 
                                :action="route('painel.forma-pagtos.destroy', $forma->id)"
                                description="o registro <br/> <strong class='text-black dark:text-white'>&ldquo;{{ $forma->descricao }}&rdquo;</strong>"
                            />

                        </div>
                    </x-meus-components.td>
                </tr>
            @endforeach
        </x-slot:body>

        {{-- SUA PAGINAÇÃO PERSONALIZADA --}}
        <x-slot:pagination>
            {{ $formas->links('vendor.pagination.customized-pagination') }}
        </x-slot:pagination>       

    </x-meus-components.index>

    @include('painel.forma-pagto.edit')

@endsection