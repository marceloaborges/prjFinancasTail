@extends('layouts.app')

@section('content')

    <x-meus-components.index
        title="Plano de Contas"
        id="plano-contas"
        heightClosed="235px"
        heightOpened="320px"
        expandable
        card
    >
        @can('cadastrar_planos')
            {{-- Create --}}
            <x-slot:acoes>
                @include('painel.plano-conta.create')            
            </x-slot:acoes>
        @endcan        

        {{-- Search --}}
        @include('painel.plano-conta.search')

        @include('painel.plano-conta.table')

    </x-meus-components.index>

    @include('painel.plano-conta.edit')

@endsection