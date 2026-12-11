{{-- resources/views/painel/banco/edit.blade.php --}}
<x-meus-components.modal 
    id="edit-banco" 
    title="Editando . . ." 
    maxWidth="2xl" 
    align="center"
>
    <div 
        x-data="{ 
            open: {{ old('validationReturn') === 'edit-banco' ? 'true' : 'false' }}, 
            id: '{{ old('id', '') }}', 
            codigo: '{{ old('codigo', '') }}',
            descricao: '{{ old('descricao', '') }}', 
            active: {{ old('active') || old('validationReturn') !== 'edit-banco' ? 'true' : 'false' }}
        }"
        @carregar-edicao-banco.window="
            $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());

            id = $event.detail.id; 
            codigo = $event.detail.codigo;
            descricao = $event.detail.descricao; 
            active = $event.detail.active; 
            open = true;

            $dispatch('open-modal-edit-banco');
        "
    >
        <form :action="'/painel/bancos/' + id" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" x-model="id">
            <input type="hidden" name="validationReturn" value="edit-banco">

            @include('painel.banco.form')

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-800">
                <x-meus-components.btn-cancelar @click="$dispatch('close-modal-edit-banco')" />
                <x-meus-components.btn-atualizar label="Atualizar" />
            </div>
        </form>
    </div>
</x-meus-components.modal>
