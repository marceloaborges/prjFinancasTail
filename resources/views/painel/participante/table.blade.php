<x-slot:thead>
    <x-meus-components.th>Nome</x-meus-components.th>
    <x-meus-components.th class="w-44">Documento</x-meus-components.th>
    <x-meus-components.th class="w-56">E-mail</x-meus-components.th>
    <x-meus-components.th class="w-56">Cidade</x-meus-components.th>
    <x-meus-components.th class="w-28 text-center">Ações</x-meus-components.th>
</x-slot:thead>

<x-slot:body>
    @forelse ($participantes as $participante)
        <tr>
            <x-meus-components.td>
                <a href="{{ route('painel.participantes.show', $participante->id) }}" class="font-medium text-blue-600 hover:underline dark:text-blue-400">
                    {{ $participante->nome }}
                </a>
            </x-meus-components.td>
            <x-meus-components.td>{{ $participante->documento ?: '-' }}</x-meus-components.td>
            <x-meus-components.td>{{ $participante->email ?: '-' }}</x-meus-components.td>
            <x-meus-components.td>
                @if($participante->cidade)
                    {{ $participante->cidade->nome }}{{ $participante->cidade->estado?->sigla ? ' - ' . $participante->cidade->estado->sigla : '' }}
                @else
                    -
                @endif
            </x-meus-components.td>
            <x-meus-components.td class="w-28 text-center">
                <div class="flex items-center justify-center gap-2">

                    <a 
                        href="{{ route('painel.participantes.show', $participante->id) }}"
                        class="text-gray-500 hover:text-green-600 transition p-1"
                        title="Visualizar"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </a>

                    @can('editar_participantes')
                    <button 
                        type="button" 
                        @click="$dispatch('carregar-edicao-participante', { 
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
                        })"
                        class="text-gray-500 hover:text-blue-600 transition p-1 cursor-pointer"
                        title="Editar Participante"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                    </button>
                    @endcan

                    @can('excluir_participantes')
                    <x-meus-components.icon-excluir 
                        :id="$participante->id" 
                        :action="route('painel.participantes.destroy', $participante->id)"
                        description="o participante <br/> <strong class='text-black dark:text-white'>&ldquo;{{ $participante->nome }}&rdquo;</strong>"
                    />
                    @endcan

                </div>
            </x-meus-components.td>
        </tr>
    @empty
        <tr>
            <x-meus-components.td colspan="5" class="py-8 text-center text-gray-500 dark:text-gray-400">
                Nenhum participante encontrado.
            </x-meus-components.td>
        </tr>
    @endforelse
</x-slot:body>

<x-slot:pagination>
    {{ $participantes->links() }}
</x-slot:pagination>
