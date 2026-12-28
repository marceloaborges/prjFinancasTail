<x-meus-components.modal 
    id="edit-participante" 
    title="Editando Participante..." 
    maxWidth="7xl" 
    align="center"
>
    <div 
        x-data="{ 
            open: {{ old('validationReturn') === 'edit-participante' ? 'true' : 'false' }}, 
            id: @js(old('id', '')), 
            nome: @js(old('nome', '')),
            documento: @js(old('documento', '')),
            telefone: @js(old('telefone', '')),
            email: @js(old('email', '')),
            cep: @js(old('cep', '')),
            logradouro: @js(old('logradouro', '')),
            numero: @js(old('numero', '')),
            complemento: @js(old('complemento', '')),
            bairro: @js(old('bairro', '')),
            cidade_id: @js(old('cidade_id', '')),
            observacao: @js(old('observacao', ''))
        }"
        @carregar-edicao-participante.window="
            $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());

            id = $event.detail.id; 
            nome = $event.detail.nome ?? '';
            documento = $event.detail.documento ?? '';
            telefone = $event.detail.telefone ?? '';
            email = $event.detail.email ?? '';
            cep = $event.detail.cep ?? '';
            logradouro = $event.detail.logradouro ?? '';
            numero = $event.detail.numero ?? '';
            complemento = $event.detail.complemento ?? '';
            bairro = $event.detail.bairro ?? '';
            cidade_id = $event.detail.cidade_id ?? '';
            observacao = $event.detail.observacao ?? '';
            open = true;

            $dispatch('open-modal-edit-participante');
        "
    >
        <form :action="'/painel/participantes/' + id" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" x-model="id">
            <input type="hidden" name="validationReturn" value="edit-participante">

            @include('painel.participante.form')

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-800">
                <x-meus-components.btn-cancelar @click="$dispatch('close-modal-edit-participante')" />
                <x-meus-components.btn-atualizar label="Atualizar" />
            </div>
        </form>
    </div>
</x-meus-components.modal>
