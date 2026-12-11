@extends('layouts.app')

@section('content')

    <x-meus-components.index 
        title="Contas" 
        id="contas" 
        heightClosed="218px" 
        heightOpened="300px"
        action="{{ route('painel.contas.index') }}" 
        method="GET"
    >

        {{-- Create --}}
        @include('painel.conta.create')

        {{-- Search --}}
        @include('painel.conta.search')

        {{-- Tabela --}}
        @include('painel.conta.table')

    </x-meus-components.index>

    @include('painel.conta.edit')

@endsection
