<x-slot:acoes>
    <x-meus-components.btn-novo 
        id="create-conta" 
        title="Cadastrando . . ." 
        label="Novo"
        :action="route('painel.contas.store')"
        :maxWidth="'3xl'"
    >
        @csrf
        <input type="hidden" name="validationReturn" value="create-conta">

        <div 
            class="space-y-4"
            x-data="{ 
                descricao: '{{ old('validationReturn') === 'create-conta' ? old('descricao', '') : '' }}', 
                conta_tipo_id: '{{ old('validationReturn') === 'create-conta' ? old('conta_tipo_id', '') : '' }}',
                banco_id: '{{ old('validationReturn') === 'create-conta' ? old('banco_id', '') : '' }}',
                user_id: '{{ old('validationReturn') === 'create-conta' ? old('user_id', auth()->id()) : auth()->id() }}',
                agencia: '{{ old('validationReturn') === 'create-conta' ? old('agencia', '') : '' }}',
                conta: '{{ old('validationReturn') === 'create-conta' ? old('conta', '') : '' }}',
                saldo_inicial: '{{ old('validationReturn') === 'create-conta' ? old('saldo_inicial', '0,00') : '0,00' }}',
                active: {{ old('validationReturn') === 'create-conta' ? (old('active') ? 'true' : 'false') : 'true' }}
            }"
            @close-modal-create-conta.window="
                descricao = ''; 
                conta_tipo_id = '';
                banco_id = '';
                user_id = '{{ auth()->id() }}';
                agencia = '';
                conta = '';
                saldo_inicial = '0,00';
                active = true;
                $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());
            "
        >
            @include('painel.conta.form')
        </div>
        
    </x-meus-components.btn-novo>
</x-slot:acoes>
