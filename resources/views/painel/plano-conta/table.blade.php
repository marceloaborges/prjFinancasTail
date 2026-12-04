{{-- CABEÇALHO --}}
<x-slot:thead>
    <x-meus-components.th>Descrição</x-meus-components.th>
    <x-meus-components.th class="w-24 text-center">...</x-meus-components.th>
</x-slot:thead>

{{-- CORPO EXPANSÍVEL --}}
<x-slot:body>
    @foreach ($classificacoes as $classificacao)

        <x-meus-components.tabela-linha
            :cols="3"
            :expandable="$classificacao->plano_contas_count > 0"
        >

            {{-- DESCRIÇÃO --}}
            <x-meus-components.td>
                <div class="flex items-center gap-2">
                    <span class="font-medium">
                        {{ $classificacao->descricao }}
                    </span>
                    <x-meus-components.badge color="gray">
                        {{ $classificacao->plano_contas_count }}
                    </x-meus-components.badge>
                </div>
            </x-meus-components.td>

            <x-meus-components.td></x-meus-components.td>

            {{-- DETALHES --}}
            <x-slot:detalhes>
                <div class="space-y-4 pl-[52px]">                     
                    @foreach($classificacao->planoContas as $planoConta)
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 text-xs">
                            <div class="pl-8">
                                <span class="text-black dark:text-white">
                                    {{ $planoConta->descricao }}
                                </span>
                            </div>
                            <div>
                                <span class="text-black dark:text-white">
                                    {{ $planoConta->planoContaTipo->descricao }}
                                </span>
                            </div>
                            <div>
                                <span class="text-black dark:text-white">
                                    @if($planoConta->active)
                                        <x-meus-components.badge color="green">Ativo</x-meus-components.badge>
                                    @else
                                        <x-meus-components.badge color="red">Inativo</x-meus-components.badge>
                                    @endif
                                </span>
                            </div>
                            <div class="flex items-end justify-end gap-2">
                                <button 
                                    type="button" 
                                    {{-- Dispara o evento 'carregar-edicao-planoConta' enviando os dados limpos do objeto --}}
                                    @click="$dispatch('carregar-edicao-plano-contas', { 
                                        id: {{ $planoConta->id }}, 
                                        segmento_id: '{{ $planoConta->segmento_id }}',
                                        plano_conta_tipo_id: '{{ $planoConta->plano_conta_tipo_id }}',
                                        plano_conta_classificacao_id: '{{ $planoConta->plano_conta_classificacao_id }}',
                                        operacao_id: '{{ $planoConta->operacao_id }}',
                                        descricao: '{{ addslashes($planoConta->descricao) }}', 
                                        active: {{ $planoConta->active == 1 ? 'true' : 'false' }} {{-- FORÇA BOOLEANO PURO --}}
                                    })"
                                    class="text-gray-500 hover:text-blue-600 transition p-1 cursor-pointer"
                                    title="Editar Cargo"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                    </svg>
                                </button>

                                {{-- COMPONENTE NOVO: EXCLUIR DINÂMICO --}}
                                <x-meus-components.icon-excluir 
                                    :id="$planoConta->id" 
                                    :action="route('painel.plano-contas.destroy', $planoConta->id)"
                                    description="o registro <br/> <strong class='text-black dark:text-white'>&ldquo;{{ $planoConta->descricao }}&rdquo;</strong>"
                                />

                            </div>
                        </div>                            
                    @endforeach                        
                </div>
            </x-slot:detalhes>

        </x-meus-components.tabela-linha>

    @endforeach
</x-slot:body>