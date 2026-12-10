@extends('layouts.app')

@section('content')

    <x-meus-components.index 
        title="Bandeiras" 
        id="bandeiras" 
        heightClosed="230px" 
        heightOpened="312px"
        action="{{ route('painel.bandeiras.index') }}" 
        method="GET"
    >

        {{-- Create --}}
        @include('painel.bandeira.create')

        {{-- Search --}}
        @include('painel.bandeira.search')

        {{-- Tabela --}}
        @include('painel.bandeira.table')

    </x-meus-components.index>

    @include('painel.bandeira.edit')

@endsection
