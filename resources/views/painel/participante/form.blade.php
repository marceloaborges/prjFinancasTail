<div class="grid grid-cols-12 gap-4">

    <x-meus-components.input-text 
        name="nome" 
        label="Nome" 
        placeholder="Nome do participante" 
        col="col-span-12 md:col-span-8" 
        x-model="nome"
        x-effect="if (open) setTimeout(() => $el.focus(), 100)"
        maxlength="100"
        required 
    />

    <x-meus-components.input-text 
        name="documento" 
        label="Documento (CPF/CNPJ)" 
        placeholder="Somente números" 
        col="col-span-12 md:col-span-4" 
        x-model="documento"
        maxlength="18"
    />

    <x-meus-components.input-text 
        name="telefone" 
        label="Telefone" 
        placeholder="(00) 00000-0000" 
        col="col-span-12 md:col-span-4" 
        x-model="telefone"
        maxlength="20"
    />

    <x-meus-components.input-text 
        name="email" 
        label="E-mail" 
        placeholder="email@exemplo.com" 
        col="col-span-12 md:col-span-8" 
        x-model="email"
        type="email"
        maxlength="255"
    />

    <div class="col-span-12">
        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200 border-b border-gray-200 dark:border-gray-700 pb-2 mt-2">Endereço</h3>
    </div>

    <x-meus-components.input-text 
        name="cep" 
        label="CEP" 
        placeholder="00000-000" 
        col="col-span-12 md:col-span-3" 
        x-model="cep"
        maxlength="9"
    />

    <x-meus-components.input-text 
        name="logradouro" 
        label="Logradouro" 
        placeholder="Rua / Avenida..." 
        col="col-span-12 md:col-span-6" 
        x-model="logradouro"
        maxlength="255"
    />

    <x-meus-components.input-text 
        name="numero" 
        label="Número" 
        placeholder="Nº" 
        col="col-span-12 md:col-span-3" 
        x-model="numero"
        maxlength="20"
    />

    <x-meus-components.input-text 
        name="complemento" 
        label="Complemento" 
        placeholder="Apto, sala..." 
        col="col-span-12 md:col-span-4" 
        x-model="complemento"
        maxlength="100"
    />

    <x-meus-components.input-text 
        name="bairro" 
        label="Bairro" 
        placeholder="Bairro" 
        col="col-span-12 md:col-span-4" 
        x-model="bairro"
        maxlength="100"
    />

    <x-meus-components.select 
        name="cidade_id" 
        label="Cidade"
        col="col-span-12 md:col-span-4"
        x-model="cidade_id"
    >
        <option value="">Selecione...</option>
        @foreach($cidades as $cidade)
            <option value="{{ $cidade->id }}">
                {{ $cidade->nome }}{{ $cidade->estado?->sigla ? ' - ' . $cidade->estado->sigla : '' }}
            </option>
        @endforeach
    </x-meus-components.select>

    <div class="col-span-12">
        <x-meus-components.textarea 
            name="observacao" 
            label="Observação" 
            placeholder="Observações..." 
            col="col-span-12" 
            rows="4"
            x-model="observacao"
        />
    </div>

</div>
