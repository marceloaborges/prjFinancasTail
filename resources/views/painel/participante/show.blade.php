@extends('layouts.app')

@section('content')
    <div class="space-y-4">

        <div class="p-2 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-800 text-xs text-gray-500 dark:text-gray-400 flex flex-col sm:flex-row justify-between gap-2">
            <div>
                <strong>Criado por:</strong> {{ $participante->userAdd?->name ?? 'Sistema' }}
                em {{ $participante->created_at?->format('d/m/Y H:i:s') }}
            </div>
            @if($participante->user_upd)
                <div>
                    <strong>Última alteração por:</strong> {{ $participante->userUpd?->name ?? 'Sistema' }}
                    em {{ $participante->updated_at?->format('d/m/Y H:i:s') }}
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-2">
            <div>
                <h2 class="text-xl font-bold text-black dark:text-white">
                    {{ $participante->nome }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Detalhes do participante</p>
            </div>

            <div class="flex items-center gap-3">
                <x-meus-components.btn-voltar :href="route('painel.participantes.index')" />

                @can('editar_participantes')
                    <button
                        type="button"
                        onclick="window.dispatchEvent(new CustomEvent('carregar-edicao-participante', { detail: {
                            id: {{ $participante->id }},
                            nome: @js($participante->nome),
                            documento: @js($participante->documento),
                            telefone: @js($participante->telefone),
                            email: @js($participante->email),
                            cep: @js($participante->cep),
                            logradouro: @js($participante->logradouro),
                            numero: @js($participante->numero),
                            complemento: @js($participante->complemento),
                            bairro: @js($participante->bairro),
                            cidade_id: @js($participante->cidade_id),
                            observacao: @js($participante->observacao)
                        }}))"
                        class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700"
                    >
                        Editar
                    </button>
                @endcan

                @can('excluir_participantes')
                    <x-meus-components.btn-excluir
                        :id="$participante->id"
                        :action="route('painel.participantes.destroy', $participante->id)"
                        :description="'o participante <strong>' . e($participante->nome) . '</strong>'"
                    />
                @endcan
            </div>
        </div>

        <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg space-y-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Dados Cadastrais
                </h3>

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12 md:col-span-6">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Nome</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-medium">{{ $participante->nome }}</p>
                    </div>

                    <div class="col-span-12 md:col-span-3">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Documento</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-mono">{{ $participante->documento ?: 'Não informado' }}</p>
                    </div>

                    <div class="col-span-12 md:col-span-3">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Telefone</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $participante->telefone ?: 'Não informado' }}</p>
                    </div>

                    <div class="col-span-12 md:col-span-6">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">E-mail</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $participante->email ?: 'Não informado' }}</p>
                    </div>

                    <div class="col-span-12 md:col-span-6">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Cidade / UF</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $participante->cidade?->nome ?? 'Não informada' }}{{ $participante->cidade?->estado?->sigla ? ' - ' . $participante->cidade->estado->sigla : '' }}
                        </p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Endereço
                </h3>

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12 md:col-span-2">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">CEP</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-mono">{{ $participante->cep ?: '-' }}</p>
                    </div>

                    <div class="col-span-12 md:col-span-6">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Logradouro</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $participante->logradouro ?: '-' }}</p>
                    </div>

                    <div class="col-span-12 md:col-span-2">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Número</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $participante->numero ?: 'S/N' }}</p>
                    </div>

                    <div class="col-span-12 md:col-span-2">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Complemento</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $participante->complemento ?: '-' }}</p>
                    </div>

                    <div class="col-span-12 md:col-span-4">
                        <label class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Bairro</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $participante->bairro ?: '-' }}</p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Observação
                </h3>
                <p class="text-sm text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $participante->observacao ?: 'Nenhuma observação informada.' }}</p>
            </div>
        </div>

    </div>

    @can('editar_participantes')
        @php($cidades = \App\Models\Cidade::with('estado')->orderBy('nome')->get())
        @include('painel.participante.edit')
    @endcan
@endsection
