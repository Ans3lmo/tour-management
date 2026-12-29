<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div class="flex flex-col gap-2">
        <label for="plate" class="font-medium text-gray-700">
            Placa
        </label>

        <input type="text" id="plate" name="plate" value="{{ old('plate', $vehicle->plate ?? '') }}"
            placeholder="Ex: ABC1D23" maxlength="7" class="border border-gray-300 rounded-lg p-3 uppercase" required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="brand" class="font-medium text-gray-700">
            Marca
        </label>

        <input type="text" id="brand" name="brand" value="{{ old('brand', $vehicle->brand ?? '') }}"
            placeholder="EX: Mercedes-Benz" maxlength="100" class="border border-gray-300 rounded-lg p-3" required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="model" class="font-medium text-gray-700">
            Modelo
        </label>

        <input type="text" id="model" name="model" value="{{ old('model', $vehicle->model ?? '') }}"
            placeholder="EX: Sprinter" maxlength="100" class="border border-gray-300 rounded-lg p-3" required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="capacity" class="font-medium text-gray-700">
            Capacidade de passageiros
        </label>

        <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $vehicle->capacity ?? '') }}"
            placeholder="EX: 20" min="1" max="32767" class="border border-gray-300 rounded-lg p-3" required>
    </div>

</div>
