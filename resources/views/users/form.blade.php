<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div class="flex flex-col gap-2">
        <label for="name" class="font-medium text-gray-700">
            Nome completo
        </label>

        <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}"
            placeholder="Nome do administrador" maxlength="255" class="border border-gray-300 rounded-lg p-3" required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="email" class="font-medium text-gray-700">
            E-mail
        </label>

        <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}"
            placeholder="usuario@email.com" maxlength="255" class="border border-gray-300 rounded-lg p-3" required>
    </div>

</div>
