{{-- CABEÇALHO DA TABELA --}}
<x-slot:thead>
    <x-meus-components.th>Descrição</x-meus-components.th>
    <x-meus-components.th>Bandeira</x-meus-components.th>
    <x-meus-components.th>Conta</x-meus-components.th>
    <x-meus-components.th class="w-20 text-center">Fechamento</x-meus-components.th>
    <x-meus-components.th class="w-20 text-center">Vencimento</x-meus-components.th>
    <x-meus-components.th class="w-28 text-right">Limite</x-meus-components.th>
    <x-meus-components.th class="w-12">Situação</x-meus-components.th>
    <x-meus-components.th class="w-24 text-center">...</x-meus-components.th>
</x-slot:thead>

{{-- CORPO DA TABELA --}}
<x-slot:body>
    @foreach ($cartoes as $cartao)
        <tr>
            <x-meus-components.td>{{ $cartao->descricao }}</x-meus-components.td>
            <x-meus-components.td>{{ $cartao->bandeira?->descricao ?? '-' }}</x-meus-components.td>
            <x-meus-components.td>{{ $cartao->conta?->descricao ?? '-' }}</x-meus-components.td>
            <x-meus-components.td class="text-center">{{ $cartao->dia_fechamento }}</x-meus-components.td>
            <x-meus-components.td class="text-center">{{ $cartao->dia_vencimento }}</x-meus-components.td>
            <x-meus-components.td align="right">R$ {{ number_format($cartao->limite, 2, ',', '.') }}</x-meus-components.td>
            <x-meus-components.td class="w-12">
                @if($cartao->active)
                    <x-meus-components.badge color="green">Ativo</x-meus-components.badge>
                @else
                    <x-meus-components.badge color="red">Inativo</x-meus-components.badge>
                @endif
            </x-meus-components.td>
            {{-- CÉLULA DE AÇÕES --}}
            <x-meus-components.td class="w-24 text-center">
                <div class="flex items-center justify-center gap-2">

                    <button 
                        type="button" 
                        {{-- Dispara o evento 'carregar-edicao-cartao' enviando os dados limpos do objeto --}}
                        @click="$dispatch('carregar-edicao-cartao', { 
                            id: {{ $cartao->id }}, 
                            descricao: '{{ addslashes($cartao->descricao) }}', 
                            bandeira_id: '{{ $cartao->bandeira_id }}',
                            conta_id: '{{ $cartao->conta_id }}',
                            numero_cartao: '{{ addslashes($cartao->numero_cartao) }}',
                            nome: '{{ addslashes($cartao->nome) }}',
                            validade: '{{ $cartao->validade?->format('Y-m-d') }}',
                            limite: '{{ number_format($cartao->limite, 2, ',', '.') }}',
                            dia_fechamento: '{{ $cartao->dia_fechamento }}',
                            dia_vencimento: '{{ $cartao->dia_vencimento }}',
                            active: {{ $cartao->active == 1 ? 'true' : 'false' }}
                        })"
                        class="text-gray-500 hover:text-blue-600 transition p-1 cursor-pointer"
                        title="Editar Cartão"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                    </button>

                    {{-- COMPONENTE NOVO: EXCLUIR DINÂMICO --}}
                    <x-meus-components.icon-excluir 
                        :id="$cartao->id" 
                        :action="route('painel.cartoes.destroy', $cartao->id)"
                        description="o registro <br/> <strong class='text-black dark:text-white'>&ldquo;{{ $cartao->descricao }}&rdquo;</strong>"
                    />

                </div>
            </x-meus-components.td>
        </tr>
    @endforeach
</x-slot:body>
