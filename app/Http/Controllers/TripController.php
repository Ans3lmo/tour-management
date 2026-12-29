<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class TripController extends Controller
{
    public function index()
    {
        $trips = Trip::with(['vehicle', 'driver'])
            ->orderBy('departure_at')
            ->get();

        return view('trips.index', compact('trips'));
    }

    public function create()
    {
        $vehicles = Vehicle::orderBy('brand')->get();
        $drivers = Driver::orderBy('name')->get();

        return view('trips.create', compact('vehicles', 'drivers'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTrip($request);

        $this->validateAvailability($validated);

        Trip::create($validated);

        return redirect()->route('trips.index')
            ->with('success', 'Viagem cadastrada com sucesso!');
    }

    public function edit(Trip $trip)
    {
        $vehicles = Vehicle::orderBy('brand')->get();
        $drivers = Driver::orderBy('name')->get();

        return view('trips.edit', compact('trip', 'vehicles', 'drivers'));
    }

    public function update(Request $request, Trip $trip)
    {
        $validated = $this->validateTrip($request);

        $this->validateAvailability($validated, $trip);

        $trip->update($validated);

        return redirect()->route('trips.index')
            ->with('success', 'Viagem atualizada com sucesso!');
    }

    public function destroy(Trip $trip)
    {
        $trip->delete();

        return redirect()->route('trips.index')
            ->with('success', 'Viagem excluída com sucesso!');
    }

    private function validateTrip(Request $request): array
    {
        return $request->validate([
            'origin' => ['required', 'string', 'max:150'],

            'destination' => [
                'bail',
                'required',
                'string',
                'max:150',
                function ($attribute, $value, $fail) use ($request) {
                    $origin = $request->input('origin');

                    if (
                        is_string($origin) &&
                        mb_strtolower(trim($value)) === mb_strtolower(trim($origin))
                    ) {
                        $fail('O destino deve ser diferente da origem.');
                    }
                },
            ],

            'departure_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'arrival_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:departure_at'],
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
        ], [
            'origin.required' => 'Informe a origem da viagem.',
            'origin.max' => 'A origem deve possuir no máximo 150 caracteres.',

            'destination.required' => 'Informe o destino da viagem.',
            'destination.max' => 'O destino deve possuir no máximo 150 caracteres.',

            'departure_at.required' => 'Informe a data e hora de partida.',
            'departure_at.date_format' => 'Informe uma data e hora de partida válida.',

            'arrival_at.required' => 'Informe a data e hora de chegada.',
            'arrival_at.date_format' => 'Informe uma data e hora de chegada válida.',
            'arrival_at.after' => 'A chegada deve ser posterior à partida.',

            'vehicle_id.required' => 'Selecione um veículo.',
            'vehicle_id.exists' => 'O veículo selecionado não existe.',

            'driver_id.required' => 'Selecione um motorista.',
            'driver_id.exists' => 'O motorista selecionado não existe.',
        ]);
    }

    private function validateAvailability(
        array $validated,
        ?Trip $trip = null
    ): void {
        $departureAt = Carbon::parse($validated['departure_at'])
            ->format('Y-m-d H:i:s');

        $arrivalAt = Carbon::parse($validated['arrival_at'])
            ->format('Y-m-d H:i:s');

        $conflict = Trip::query()
            ->where('departure_at', '<', $arrivalAt)
            ->where('arrival_at', '>', $departureAt)
            ->where(function ($query) use ($validated) {
                $query->where('vehicle_id', $validated['vehicle_id'])
                    ->orWhere('driver_id', $validated['driver_id']);
            })
            ->when($trip !== null, function ($query) use ($trip) {
                $query->where('id', '!=', $trip->id);
            })
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'availability' => 'O veículo ou motorista selecionado já está vinculado a outra viagem nesse período.',
            ]);
        }
    }
}
