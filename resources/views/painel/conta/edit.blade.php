{{-- resources/views/painel/conta/edit.blade.php --}}
<x-meus-components.modal 
    id="edit-conta" 
    title="Editando . . ." 
    maxWidth="3xl" 
    align="center"
>
    <div 
        x-data="{ 
            open: {{ old('validationReturn') === 'edit-conta' ? 'true' : 'false' }}, 
            id: '{{ old('id', '') }}', 
            descricao: '{{ old('descricao', '') }}', 
            conta_tipo_id: '{{ old('conta_tipo_id', '') }}',
            banco_id: '{{ old('banco_id', '') }}',
            user_id: '{{ old('user_id', '') }}',
            agencia: '{{ old('agencia', '') }}',
            conta: '{{ old('conta', '') }}',
            saldo_inicial: '{{ old('saldo_inicial', '') }}',
            active: {{ old('active') || old('validationReturn') !== 'edit-conta' ? 'true' : 'false' }}
        }"
        @carregar-edicao-conta.window="
            $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());

            id = $event.detail.id; 
            descricao = $event.detail.descricao; 
            conta_tipo_id = $event.detail.conta_tipo_id;
            banco_id = $event.detail.banco_id;
            user_id = $event.detail.user_id;
            agencia = $event.detail.agencia;
            conta = $event.detail.conta;
            saldo_inicial = $event.detail.saldo_inicial;
            active = $event.detail.active; 
            open = true;

            $dispatch('open-modal-edit-conta');
        "
    >
        <form :action="'/painel/contas/' + id" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" x-model="id">
            <input type="hidden" name="validationReturn" value="edit-conta">

            @include('painel.conta.form')

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-800">
                <x-meus-components.btn-cancelar @click="$dispatch('close-modal-edit-conta')" />
                <x-meus-components.btn-atualizar label="Atualizar" />
            </div>
        </form>
    </div>
</x-meus-components.modal>
