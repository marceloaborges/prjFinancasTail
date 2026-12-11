<x-slot:acoes>
    <x-meus-components.btn-novo 
        id="create-banco" 
        title="Cadastrando . . ." 
        label="Novo"
        :action="route('painel.bancos.store')"
        :maxWidth="'2xl'"
    >
        @csrf
        <input type="hidden" name="validationReturn" value="create-banco">

        <div 
            class="space-y-4"
            x-data="{ 
                codigo: '{{ old('validationReturn') === 'create-banco' ? old('codigo', '') : '' }}', 
                descricao: '{{ old('validationReturn') === 'create-banco' ? old('descricao', '') : '' }}',
                active: {{ old('validationReturn') === 'create-banco' ? (old('active') ? 'true' : 'false') : 'true' }}
            }"
            @close-modal-create-banco.window="
                codigo = '';
                descricao = ''; 
                active = true;
                $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());
            "
        >
            @include('painel.banco.form')
        </div>
        
    </x-meus-components.btn-novo>
</x-slot:acoes>
