<div class="grid grid-cols-12 gap-4">

    <x-meus-components.input-text 
        name="descricao" 
        label="Descrição" 
        placeholder="Ex: Conta Corrente Itaú" 
        col="col-span-12" 
        x-model="descricao"
        x-effect="if (open) setTimeout(() => $el.focus(), 100)"
        required 
    />

    <x-meus-components.select
        name="conta_tipo_id"
        label="Tipo de Conta"
        col="col-span-12 md:col-span-6 lg:col-span-4"
        x-model="conta_tipo_id"
        required
    >
        <option value="">Selecione...</option>
        @foreach($tipos as $tipo)
            <option value="{{ $tipo->id }}">{{ $tipo->descricao }}</option>
        @endforeach
    </x-meus-components.select>

    <x-meus-components.select
        name="banco_id"
        label="Banco"
        col="col-span-12 md:col-span-6 lg:col-span-4"
        x-model="banco_id"
    >
        <option value="">Selecione...</option>
        @foreach($bancos->where('active', 1) as $banco)
            <option value="{{ $banco->id }}">{{ $banco->descricao }}</option>
        @endforeach
    </x-meus-components.select>

    <x-meus-components.select
        name="user_id"
        label="Usuário"
        col="col-span-12 md:col-span-6 lg:col-span-4"
        x-model="user_id"
        required
    >
        <option value="">Selecione...</option>
        @foreach($usuarios as $usuario)
            <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
        @endforeach
    </x-meus-components.select>

    <x-meus-components.input-text 
        name="agencia" 
        label="Agência" 
        placeholder="Ex: 0001" 
        col="col-span-12 md:col-span-6 lg:col-span-4" 
        x-model="agencia"
        maxlength="20"
    />

    <x-meus-components.input-text 
        name="conta" 
        label="Conta" 
        placeholder="Ex: 12345-6" 
        col="col-span-12 md:col-span-6 lg:col-span-4" 
        x-model="conta"
        maxlength="20"
    />

    <x-meus-components.input-text 
        name="saldo_inicial" 
        label="Saldo Inicial (R$)" 
        placeholder="Ex: 0,00" 
        col="col-span-12 md:col-span-6 lg:col-span-4" 
        x-model="saldo_inicial"
        inputmode="decimal"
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
