<div class="grid grid-cols-12 gap-4">

    <x-meus-components.input-text 
        name="codigo" 
        label="Código" 
        placeholder="Ex: 001" 
        col="col-span-12 md:col-span-4" 
        x-model="codigo"
        x-effect="if (open) setTimeout(() => $el.focus(), 100)"
        maxlength="10"
        required 
    />

    <x-meus-components.input-text 
        name="descricao" 
        label="Descrição" 
        placeholder="Ex: Banco do Brasil" 
        col="col-span-12 md:col-span-8" 
        x-model="descricao"
        required 
    />

    <div class="col-span-12">
        <x-meus-components.toggle 
            name="active" 
            label="Ativo?" 
            modelAlpine="active"
        />
    </div>

</div>
