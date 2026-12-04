<x-meus-components.btn-novo 
    id="create-plano-conta" 
    title="Cadastrando . . ." 
    label="Novo"
    :action="route('painel.plano-contas.store')"
    maxWidth="3xl"
>
    @csrf
    <input type="hidden" name="validationReturn" value="create-plano-conta">

    {{-- 
       ⚡ INICIALIZAÇÃO SEGURA DO ESCREVENTE DO ALPINE PARA O CADASTRO.
       Dizemos ao Alpine: "Para este formulário, use variáveis limpas!"
       Isso blinda o input contra o lixo do escopo global.
    --}}
    <div 
        x-data="{ 
            plano_conta_classificacao_id: '{{ old('validationReturn') === 'create-plano-conta' ? old('plano_conta_classificacao_id', '') : '' }}',
            descricao: '{{ old('validationReturn') === 'create-plano-conta' ? old('descricao', '') : '' }}', 
            active: {{ old('validationReturn') === 'create-plano-conta' ? (old('active') ? 'true' : 'false') : 'true' }}
        }"
        x-init="if ({{ old('validationReturn') === 'create-plano-conta' ? 'true' : 'false' }}) open = true"
        class="space-y-3"
        @close-modal-create-plano-conta.window="
            // 🧹 Remove fisicamente os alertas de erro do Laravel de dentro deste bloco
            $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());
        "
    >
        
        {{-- ⚡ INJEÇÃO DIRETA DOS CAMPOS UNIFICADOS --}}
        @include('painel.plano-conta.form')
        
    </div>
    
</x-meus-components.btn-novo>