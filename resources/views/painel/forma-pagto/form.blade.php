<x-meus-components.input-text 
    name="descricao" 
    label="Descrição" 
    placeholder="Ex: Boleto - Dinheiro - Pix " 
    col="col-span-12" 
    x-model="descricao" {{-- O Alpine vincula dinamicamente aqui --}}
    x-effect="if (open) setTimeout(() => $el.focus(), 100)"
    required 
/>

<x-meus-components.toggle 
    name="active" 
    label="Ativa?" 
    modelAlpine="active"
/>