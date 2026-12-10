{{-- resources/views/painel/cartao/edit.blade.php --}}
<x-meus-components.modal 
    id="edit-cartao" 
    title="Editando . . ." 
    maxWidth="3xl" 
    align="center"
>
    <div 
        x-data="{ 
            open: {{ old('validationReturn') === 'edit-cartao' ? 'true' : 'false' }}, 
            id: '{{ old('id', '') }}', 
            descricao: '{{ old('descricao', '') }}', 
            bandeira_id: '{{ old('bandeira_id', '') }}',
            conta_id: '{{ old('conta_id', '') }}',
            numero_cartao: '{{ old('numero_cartao', '') }}',
            nome: '{{ old('nome', '') }}',
            validade: '{{ old('validade', '') }}',
            limite: '{{ old('limite', '') }}',
            dia_fechamento: '{{ old('dia_fechamento', '') }}',
            dia_vencimento: '{{ old('dia_vencimento', '') }}',
            active: {{ old('active') || old('validationReturn') !== 'edit-cartao' ? 'true' : 'false' }}
        }"
        @carregar-edicao-cartao.window="
            // 🧹 Limpa os erros velhos antes de carregar o novo item
            $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());

            id = $event.detail.id; 
            descricao = $event.detail.descricao; 
            bandeira_id = $event.detail.bandeira_id;
            conta_id = $event.detail.conta_id;
            numero_cartao = $event.detail.numero_cartao;
            nome = $event.detail.nome;
            validade = $event.detail.validade;
            limite = $event.detail.limite;
            dia_fechamento = $event.detail.dia_fechamento;
            dia_vencimento = $event.detail.dia_vencimento;
            active = $event.detail.active; 
            open = true;

            // Dispatch para abrir o modal genérico
            $dispatch('open-modal-edit-cartao');
        "
    >
        <form :action="'/painel/cartoes/' + id" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" x-model="id">
            <input type="hidden" name="validationReturn" value="edit-cartao">

            {{-- ⚡ INJEÇÃO DOS MESMOS CAMPOS UNIFICADOS --}}
            @include('painel.cartao.form')

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-800">
                <x-meus-components.btn-cancelar @click="$dispatch('close-modal-edit-cartao')" />
                <x-meus-components.btn-atualizar label="Atualizar" />
            </div>
        </form>
    </div>
</x-meus-components.modal>
