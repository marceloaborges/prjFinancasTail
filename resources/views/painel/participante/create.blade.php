<x-slot:acoes>
    <x-meus-components.btn-novo 
        id="create-participante" 
        title="Cadastrando Participante..." 
        label="Novo"
        :action="route('painel.participantes.store')"
        :maxWidth="'7xl'"
    >
        @csrf
        <input type="hidden" name="validationReturn" value="create-participante">

        <div 
            class="space-y-4"
            x-data="{ 
                nome: @js(old('validationReturn') === 'create-participante' ? old('nome', '') : ''),
                documento: @js(old('validationReturn') === 'create-participante' ? old('documento', '') : ''),
                telefone: @js(old('validationReturn') === 'create-participante' ? old('telefone', '') : ''),
                email: @js(old('validationReturn') === 'create-participante' ? old('email', '') : ''),
                cep: @js(old('validationReturn') === 'create-participante' ? old('cep', '') : ''),
                logradouro: @js(old('validationReturn') === 'create-participante' ? old('logradouro', '') : ''),
                numero: @js(old('validationReturn') === 'create-participante' ? old('numero', '') : ''),
                complemento: @js(old('validationReturn') === 'create-participante' ? old('complemento', '') : ''),
                bairro: @js(old('validationReturn') === 'create-participante' ? old('bairro', '') : ''),
                cidade_id: @js(old('validationReturn') === 'create-participante' ? old('cidade_id', '') : ''),
                observacao: @js(old('validationReturn') === 'create-participante' ? old('observacao', '') : '')
            }"
            @close-modal-create-participante.window="
                nome = '';
                documento = '';
                telefone = '';
                email = '';
                cep = '';
                logradouro = '';
                numero = '';
                complemento = '';
                bairro = '';
                cidade_id = '';
                observacao = '';
                $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());
            "
        >
            @include('painel.participante.form')
        </div>
        
    </x-meus-components.btn-novo>
</x-slot:acoes>
