<x-slot:acoes>
    <x-meus-components.btn-novo 
        id="create-cartao" 
        title="Cadastrando . . ." 
        label="Novo"
        :action="route('painel.cartoes.store')"
        :maxWidth="'5xl'"
    >
        @csrf
        <input type="hidden" name="validationReturn" value="create-cartao">

        {{-- 
           ⚡ INICIALIZAÇÃO SEGURA DO ESCOPO ALPINE PARA O CADASTRO.
           Dizemos ao Alpine: "Para este formulário, use variáveis limpas!"
           Isso blinda os inputs contra o lixo do escopo global.
        --}}
        <div 
            class="space-y-4"
            x-data="{ 
                descricao: '{{ old('validationReturn') === 'create-cartao' ? old('descricao', '') : '' }}', 
                bandeira_id: '{{ old('validationReturn') === 'create-cartao' ? old('bandeira_id', '') : '' }}',
                conta_id: '{{ old('validationReturn') === 'create-cartao' ? old('conta_id', '') : '' }}',
                numero_cartao: '{{ old('validationReturn') === 'create-cartao' ? old('numero_cartao', '') : '' }}',
                nome: '{{ old('validationReturn') === 'create-cartao' ? old('nome', '') : '' }}',
                validade: '{{ old('validationReturn') === 'create-cartao' ? old('validade', '') : '' }}',
                limite: '{{ old('validationReturn') === 'create-cartao' ? old('limite', '') : '' }}',
                dia_fechamento: '{{ old('validationReturn') === 'create-cartao' ? old('dia_fechamento', '') : '' }}',
                dia_vencimento: '{{ old('validationReturn') === 'create-cartao' ? old('dia_vencimento', '') : '' }}',
                active: {{ old('validationReturn') === 'create-cartao' ? (old('active') ? 'true' : 'false') : 'true' }}
            }"
            @close-modal-create-cartao.window="
                descricao = ''; 
                bandeira_id = '';
                conta_id = '';
                numero_cartao = '';
                nome = '';
                validade = '';
                limite = '';
                dia_fechamento = '';
                dia_vencimento = '';
                active = true;
                // 🧹 Remove fisicamente os alertas de erro do Laravel de dentro deste bloco
                $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());
            "
        >
            
            {{-- ⚡ INJEÇÃO DIRETA DOS CAMPOS UNIFICADOS --}}
            @include('painel.cartao.form')
            
        </div>
        
    </x-meus-components.btn-novo>
</x-slot:acoes>
