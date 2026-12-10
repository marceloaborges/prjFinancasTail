@extends('layouts.app')

@section('content')

    <x-meus-components.index 
        title="Cartões" 
        id="cartoes" 
        heightClosed="235px" 
        heightOpened="320px"
        action="{{ route('painel.cartoes.index') }}" 
        method="GET"
    >

        {{-- Create --}}
        @include('painel.cartao.create')

        {{-- Search --}}
        @include('painel.cartao.search')

        {{-- Tabela --}}
        @include('painel.cartao.table')

    </x-meus-components.index>

    @include('painel.cartao.edit')

@endsection
