<x-slot:acoes>
    <x-meus-components.btn-novo 
        id="create-bandeira" 
        title="Cadastrando . . ." 
        label="Novo"
        :action="route('painel.bandeiras.store')"
        :maxWidth="'md'"
    >
        @csrf
        <input type="hidden" name="validationReturn" value="create-bandeira">

        {{-- 
           ⚡ INICIALIZAÇÃO SEGURA DO ESCOPO ALPINE PARA O CADASTRO.
           Dizemos ao Alpine: "Para este formulário, use variáveis limpas!"
           Isso blinda o input contra o lixo do escopo global.
        --}}
        <div 
            class="space-y-4"
            x-data="{ 
                descricao: '{{ old('validationReturn') === 'create-bandeira' ? old('descricao', '') : '' }}', 
                active: {{ old('validationReturn') === 'create-bandeira' ? (old('active') ? 'true' : 'false') : 'true' }}
            }"
            @close-modal-create-bandeira.window="
                descricao = ''; 
                active = true;
                // 🧹 Remove fisicamente os alertas de erro do Laravel de dentro deste bloco
                $el.querySelectorAll('[role=\'alert\']').forEach(el => el.remove());
            "
        >
            
            {{-- ⚡ INJEÇÃO DIRETA DOS CAMPOS UNIFICADOS --}}
            @include('painel.bandeira.form')
            
        </div>
        
    </x-meus-components.btn-novo>
</x-slot:acoes>
