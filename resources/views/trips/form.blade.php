<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div class="flex flex-col gap-2">
        <label for="origin" class="font-medium text-gray-700">
            Origem
        </label>

        <input type="text" id="origin" name="origin" value="{{ old('origin', $trip->origin ?? '') }}"
            placeholder="Ex: Pelotas" maxlength="150" class="border border-gray-300 rounded-lg p-3" required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="destination" class="font-medium text-gray-700">
            Destino
        </label>

        <input type="text" id="destination" name="destination"
            value="{{ old('destination', $trip->destination ?? '') }}" placeholder="Ex: Porto Alegre" maxlength="150"
            class="border border-gray-300 rounded-lg p-3" required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="departure_at" class="font-medium text-gray-700">
            Data e hora de partida
        </label>

        <input type="datetime-local" id="departure_at" name="departure_at"
            value="{{ old('departure_at', isset($trip) ? $trip->departure_at->format('Y-m-d\TH:i') : '') }}"
            class="border border-gray-300 rounded-lg p-3" required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="arrival_at" class="font-medium text-gray-700">
            Data e hora de chegada
        </label>

        <input type="datetime-local" id="arrival_at" name="arrival_at"
            value="{{ old('arrival_at', isset($trip) ? $trip->arrival_at->format('Y-m-d\TH:i') : '') }}"
            class="border border-gray-300 rounded-lg p-3" required>
    </div>

    <div class="flex flex-col gap-2">
        <label for="vehicle_id" class="font-medium text-gray-700">
            Veículo
        </label>

        <select id="vehicle_id" name="vehicle_id" class="border border-gray-300 rounded-lg p-3" required>

            <option value="">Selecione um veículo</option>

            @foreach ($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}" @selected(old('vehicle_id', $trip->vehicle_id ?? '') == $vehicle->id)>

                    {{ $vehicle->brand }} - {{ $vehicle->model }} - {{ $vehicle->plate }}

                </option>
            @endforeach

        </select>
    </div>

    <div class="flex flex-col gap-2">
        <label for="driver_id" class="font-medium text-gray-700">
            Motorista
        </label>

        <select id="driver_id" name="driver_id" class="border border-gray-300 rounded-lg p-3" required>

            <option value="">Selecione um motorista</option>

            @foreach ($drivers as $driver)
                <option value="{{ $driver->id }}" @selected(old('driver_id', $trip->driver_id ?? '') == $driver->id)>

                    {{ $driver->name }}

                </option>
            @endforeach

        </select>
    </div>

</div>
