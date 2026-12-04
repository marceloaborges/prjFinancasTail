<x-meus-components.modal 
    id="edit-plano-contas" 
    title="Editando . . ." 
    maxWidth="3xl" 
    align="center"
>
    <div 
        x-data="{ 
            id: '{{ old('id', '') }}', 
            plano_conta_tipo_id: '{{ old('plano_conta_tipo_id', '') }}', 
            plano_conta_classificacao_id: '{{ old('plano_conta_classificacao_id', '') }}', 
            operacao_id: '{{ old('operacao_id', '') }}', 
            descricao: '{{ old('descricao', '') }}', 
            active: {{ old('active') || old('validationReturn') !== 'edit' ? 'true' : 'false' }},
        }"
        @carregar-edicao-plano-contas.window="
            // 🧹 Limpa alertas antigos de validação
            $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());

            id = $event.detail.id; 
            plano_conta_tipo_id = $event.detail.plano_conta_tipo_id; 
            plano_conta_classificacao_id = $event.detail.plano_conta_classificacao_id; 
            operacao_id = $event.detail.operacao_id;
            descricao = $event.detail.descricao;
            active = $event.detail.active;
            
            // Dispatch para abrir o modal genérico
            $dispatch('open-modal-edit-plano-contas');
        "
    >
        <form :action="'/painel/plano-contas/' + id" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <input type="hidden" name="id" x-model="id">
            <input type="hidden" name="validationReturn" value="edit">

            {{-- ⚡ Injeção do Form unificado --}}
            @include('painel.plano-conta.form')

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-800">
                <x-meus-components.btn-cancelar @click="$dispatch('close-modal-edit-plano-contas')" />
                <x-meus-components.btn-atualizar label="Atualizar" />
            </div>
        </form>
    </div>
</x-meus-components.modal>