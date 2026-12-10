{{-- resources/views/painel/bandeira/edit.blade.php --}}
<x-meus-components.modal 
    id="edit-bandeira" 
    title="Editando . . ." 
    maxWidth="md" 
    align="center"
>
    <div 
        x-data="{ 
            open: {{ old('validationReturn') === 'edit-bandeira' ? 'true' : 'false' }}, 
            id: '{{ old('id', '') }}', 
            descricao: '{{ old('descricao', '') }}', 
            active: {{ old('active') || old('validationReturn') !== 'edit-bandeira' ? 'true' : 'false' }}
        }"
        @carregar-edicao-bandeira.window="
            // 🧹 Limpa os erros velhos antes de carregar o novo item
            $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());

            id = $event.detail.id; 
            descricao = $event.detail.descricao; 
            active = $event.detail.active; 
            open = true;

            // Dispatch para abrir o modal genérico
            $dispatch('open-modal-edit-bandeira');
        "
    >
        <form :action="'/painel/bandeiras/' + id" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" x-model="id">
            <input type="hidden" name="validationReturn" value="edit-bandeira">

            {{-- ⚡ INJEÇÃO DOS MESMOS CAMPOS UNIFICADOS --}}
            @include('painel.bandeira.form')

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-800">
                <x-meus-components.btn-cancelar @click="$dispatch('close-modal-edit-bandeira')" />
                <x-meus-components.btn-atualizar label="Atualizar" />
            </div>
        </form>
    </div>
</x-meus-components.modal>
