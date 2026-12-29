<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div class="flex flex-col gap-2">
        <label for="name" class="font-medium text-gray-700">
            Nome completo
        </label>

        <input type="text" id="name" name="name"
            value="{{ old('name', $driver->name ?? '') }}"
            placeholder="Nome do motorista"
            maxlength="150"
            class="border border-gray-300 rounded-lg p-3"
            required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="cpf" class="font-medium text-gray-700">
            CPF
        </label>

        <input type="text" id="cpf" name="cpf"
            value="{{ old('cpf', $driver->cpf ?? '') }}"
            placeholder="Informe o CPF (11)"
            inputmode="numeric"
            maxlength="11"
            class="border border-gray-300 rounded-lg p-3"
            required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="license_number" class="font-medium text-gray-700">
            CNH
        </label>

        <input type="text" id="license_number" name="license_number"
            value="{{ old('license_number', $driver->license_number ?? '') }}"
            placeholder="Informe a CNH (11)"
            inputmode="numeric"
            maxlength="11"
            class="border border-gray-300 rounded-lg p-3"
            required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="phone" class="font-medium text-gray-700">
            Telefone
        </label>

        <input type="tel" id="phone" name="phone"
            value="{{ old('phone', $driver->phone ?? '') }}"
            placeholder="Informe o telefone"
            maxlength="11"
            class="border border-gray-300 rounded-lg p-3"
            required>
    </div>

</div>