@extends('layouts.app')

@section('content')

    <x-meus-components.index 
        title="Bancos" 
        id="bancos" 
        heightClosed="235px" 
        heightOpened="280px"
        action="{{ route('painel.bancos.index') }}" 
        method="GET"
    >

        {{-- Create --}}
        @include('painel.banco.create')

        {{-- Search --}}
        @include('painel.banco.search')

        {{-- Tabela --}}
        @include('painel.banco.table')

    </x-meus-components.index>

    @include('painel.banco.edit')

@endsection
