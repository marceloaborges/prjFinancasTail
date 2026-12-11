{{-- CABEÇALHO DA TABELA --}}
<x-slot:thead>
    <x-meus-components.th>Descrição</x-meus-components.th>
    <x-meus-components.th>Tipo</x-meus-components.th>
    <x-meus-components.th>Banco</x-meus-components.th>
    <x-meus-components.th>Agência</x-meus-components.th>
    <x-meus-components.th>Conta</x-meus-components.th>
    <x-meus-components.th class="w-28 text-right">Saldo Inicial</x-meus-components.th>
    <x-meus-components.th class="w-12">Situação</x-meus-components.th>
    <x-meus-components.th class="w-24 text-center">...</x-meus-components.th>
</x-slot:thead>

{{-- CORPO DA TABELA --}}
<x-slot:body>
    @foreach ($contas as $conta)
        <tr>
            <x-meus-components.td>{{ $conta->descricao }}</x-meus-components.td>
            <x-meus-components.td>{{ $conta->contaTipo?->descricao ?? '-' }}</x-meus-components.td>
            <x-meus-components.td>{{ $conta->banco?->descricao ?? '-' }}</x-meus-components.td>
            <x-meus-components.td>{{ $conta->agencia ?? '-' }}</x-meus-components.td>
            <x-meus-components.td>{{ $conta->conta ?? '-' }}</x-meus-components.td>
            <x-meus-components.td align="right">R$ {{ number_format($conta->saldo_inicial, 2, ',', '.') }}</x-meus-components.td>
            <x-meus-components.td class="w-12">
                @if($conta->active)
                    <x-meus-components.badge color="green">Ativo</x-meus-components.badge>
                @else
                    <x-meus-components.badge color="red">Inativo</x-meus-components.badge>
                @endif
            </x-meus-components.td>
            <x-meus-components.td class="w-24 text-center">
                <div class="flex items-center justify-center gap-2">

                    <button 
                        type="button" 
                        @click="$dispatch('carregar-edicao-conta', { 
                            id: {{ $conta->id }}, 
                            descricao: '{{ addslashes($conta->descricao) }}', 
                            conta_tipo_id: '{{ $conta->conta_tipo_id }}',
                            banco_id: '{{ $conta->banco_id }}',
                            user_id: '{{ $conta->user_id }}',
                            agencia: '{{ addslashes($conta->agencia) }}',
                            conta: '{{ addslashes($conta->conta) }}',
                            saldo_inicial: '{{ number_format($conta->saldo_inicial, 2, ',', '.') }}',
                            active: {{ $conta->active == 1 ? 'true' : 'false' }}
                        })"
                        class="text-gray-500 hover:text-blue-600 transition p-1 cursor-pointer"
                        title="Editar Conta"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                    </button>

                    <x-meus-components.icon-excluir 
                        :id="$conta->id" 
                        :action="route('painel.contas.destroy', $conta->id)"
                        description="o registro <br/> <strong class='text-black dark:text-white'>&ldquo;{{ $conta->descricao }}&rdquo;</strong>"
                    />

                </div>
            </x-meus-components.td>
        </tr>
    @endforeach
</x-slot:body>
