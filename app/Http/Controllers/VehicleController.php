<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::orderBy('brand')->get();

        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateVehicle($request);

        Vehicle::create($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Veículo cadastrado com sucesso!');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $this->validateVehicle($request, $vehicle);

        $vehicle->update($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Veículo atualizado com sucesso!');
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->trips()->exists()) {
            return redirect()->route('vehicles.index')
                ->with('error', 'Não é possível excluir um veículo vinculado a viagens.');
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', 'Veículo excluído com sucesso!');
    }

    private function validateVehicle(
        Request $request,
        ?Vehicle $vehicle = null
    ): array {
        $plate = $request->input('plate');

        if (is_string($plate)) {
            $request->merge([
                'plate' => strtoupper(trim($plate)),
            ]);
        }

        $plateRule = Rule::unique('vehicles', 'plate');

        if ($vehicle !== null) {
            $plateRule->ignore($vehicle->id);
        }

        return $request->validate([
            'plate' => [
                'required',
                'string',
                'regex:/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/',
                $plateRule,
            ],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:32767'],
        ], [
            'plate.required' => 'Informe a placa do veículo.',
            'plate.regex' => 'Informe uma placa válida.',
            'plate.unique' => 'Esta placa já está cadastrada.',

            'brand.required' => 'Informe a marca do veículo.',
            'brand.max' => 'A marca deve possuir no máximo 100 caracteres.',

            'model.required' => 'Informe o modelo do veículo.',
            'model.max' => 'O modelo deve possuir no máximo 100 caracteres.',

            'capacity.required' => 'Informe a capacidade do veículo.',
            'capacity.integer' => 'A capacidade deve ser um número inteiro.',
            'capacity.min' => 'A capacidade deve ser maior que zero.',
            'capacity.max' => 'A capacidade informada excede o limite permitido.',
        ]);
    }
}
