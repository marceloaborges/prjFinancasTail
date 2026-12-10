<div class="grid grid-cols-12 gap-4">

    <x-meus-components.input-text 
        name="descricao" 
        label="Descrição" 
        placeholder="Ex: Cartão Nubank - Cartão Inter " 
        col="col-span-12" 
        x-model="descricao" {{-- O Alpine vincula dinamicamente aqui --}}
        x-effect="if (open) setTimeout(() => $el.focus(), 100)"
        required 
    />

    <x-meus-components.select
        name="bandeira_id"
        label="Bandeira"
        col="col-span-12 md:col-span-6 lg:col-span-4"
        x-model="bandeira_id"
        required
    >
        <option value="">Selecione...</option>
        @foreach($bandeiras as $bandeira)
            <option value="{{ $bandeira->id }}">{{ $bandeira->descricao }}</option>
        @endforeach
    </x-meus-components.select>

    <x-meus-components.select
        name="conta_id"
        label="Conta"
        col="col-span-12 md:col-span-6 lg:col-span-4"
        x-model="conta_id"
    >
        <option value="">Selecione...</option>
        @foreach($contas as $conta)
            <option value="{{ $conta->id }}">{{ $conta->descricao }}</option>
        @endforeach
    </x-meus-components.select>

    <x-meus-components.input-text 
        name="numero_cartao" 
        label="Número do Cartão" 
        placeholder="Ex: 0000 0000 0000 0000" 
        col="col-span-12 md:col-span-6 lg:col-span-4" 
        x-model="numero_cartao"
        maxlength="50"
    />

    <x-meus-components.input-text 
        name="nome" 
        label="Nome Impresso" 
        placeholder="Ex: JOÃO DA SILVA" 
        col="col-span-12 md:col-span-6 lg:col-span-4" 
        x-model="nome"
        maxlength="100"
    />

    <x-meus-components.input-date 
        name="validade" 
        label="Validade" 
        col="col-span-12 md:col-span-6 lg:col-span-4" 
        x-model="validade"
    />

    <x-meus-components.input-text 
        name="limite" 
        label="Limite (R$)" 
        placeholder="Ex: 1.500,00" 
        col="col-span-12 md:col-span-6 lg:col-span-4" 
        x-model="limite"
        inputmode="decimal"
        required 
    />

    <x-meus-components.input-text 
        name="dia_fechamento" 
        label="Dia de Fechamento" 
        type="number"
        min="1"
        max="31"
        placeholder="Ex: 10" 
        col="col-span-12 md:col-span-6 lg:col-span-4" 
        x-model="dia_fechamento"
        required 
    />

    <x-meus-components.input-text 
        name="dia_vencimento" 
        label="Dia de Vencimento" 
        type="number"
        min="1"
        max="31"
        placeholder="Ex: 20" 
        col="col-span-12 md:col-span-6 lg:col-span-4" 
        x-model="dia_vencimento"
        required 
    />

    <div class="col-span-12 md:col-span-6 lg:col-span-4">
        <x-meus-components.toggle 
            name="active" 
            label="Ativo?" 
            modelAlpine="active"
        />
    </div>

</div>
