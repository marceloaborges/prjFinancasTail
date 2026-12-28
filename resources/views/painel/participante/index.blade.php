@extends('layouts.app')

@section('content')

    <x-meus-components.index 
        title="Participantes" 
        id="participantes" 
        heightClosed="235px" 
        heightOpened="280px"
        action="{{ route('painel.participantes.index') }}" 
        method="GET"
    >

        {{-- Create --}}
        @include('painel.participante.create')

        {{-- Search --}}
        @include('painel.participante.search')

        {{-- Tabela --}}
        @include('painel.participante.table')

    </x-meus-components.index>

    @include('painel.participante.edit')

@endsection
