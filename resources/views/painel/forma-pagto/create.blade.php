<x-slot:acoes>
    <x-meus-components.btn-novo 
        id="create-forma" 
        title="Cadastrando . . ." 
        label="Novo"
        :action="route('painel.forma-pagtos.store')"
        :maxWidth="'md'"
    >
        @csrf
        <input type="hidden" name="validationReturn" value="create-forma">

        {{-- 
           ⚡ INICIALIZAÇÃO SEGURA DO ESCREVENTE DO ALPINE PARA O CADASTRO.
           Dizemos ao Alpine: "Para este formulário, use variáveis limpas!"
           Isso blinda o input contra o lixo do escopo global.
        --}}
        <div 
            class="space-y-4"
            x-data="{ 
                descricao: '{{ old('validationReturn') === 'create-forma' ? old('descricao', '') : '' }}', 
                active: {{ old('validationReturn') === 'create-forma' ? (old('active') ? 'true' : 'false') : 'true' }}
            }"
            @close-modal-create-forma.window="
                descricao = ''; 
                active = true;
                // 🧹 Remove fisicamente os alertas de erro do Laravel de dentro deste bloco
                $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());
            "
        >
            
            {{-- ⚡ INJEÇÃO DIRETA DOS CAMPOS UNIFICADOS --}}
            @include('painel.forma-pagto.form')
            
        </div>
        
    </x-meus-components.btn-novo>
</x-slot:acoes>