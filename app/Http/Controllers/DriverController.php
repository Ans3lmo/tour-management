<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::orderBy('name')->get();

        return view('drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('drivers.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateDriver($request);

        Driver::create($validated);

        return redirect()->route('drivers.index')
            ->with('success', 'Motorista cadastrado com sucesso!');
    }

    public function edit(Driver $driver)
    {
        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $validated = $this->validateDriver($request, $driver);

        $driver->update($validated);

        return redirect()->route('drivers.index')
            ->with('success', 'Motorista atualizado com sucesso!');
    }

    public function destroy(Driver $driver)
    {
        if ($driver->trips()->exists()) {
            return redirect()->route('drivers.index')
                ->with('error', 'Não é possível excluir um motorista vinculado a viagens.');
        }

        $driver->delete();

        return redirect()->route('drivers.index')
            ->with('success', 'Motorista excluído com sucesso!');
    }

    private function validateDriver(Request $request, ?Driver $driver = null): array
    {
        $cpfRule = Rule::unique('drivers', 'cpf');
        $licenseRule = Rule::unique('drivers', 'license_number');

        if ($driver !== null) {
            $cpfRule->ignore($driver->id);
            $licenseRule->ignore($driver->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'cpf' => ['required', 'digits:11', $cpfRule],
            'license_number' => ['required', 'digits:11', $licenseRule],
            'phone' => ['required', 'digits_between:10,11'],
        ], [
            'name.required' => 'Informe o nome do motorista.',
            'name.max' => 'O nome deve possuir no máximo 150 caracteres.',

            'cpf.required' => 'Informe o CPF.',
            'cpf.digits' => 'O CPF deve possuir 11 dígitos numéricos.',
            'cpf.unique' => 'Este CPF já está cadastrado.',

            'license_number.required' => 'Informe a CNH.',
            'license_number.digits' => 'A CNH deve possuir 11 dígitos numéricos.',
            'license_number.unique' => 'Esta CNH já está cadastrada.',

            'phone.required' => 'Informe o telefone.',
            'phone.digits_between' => 'O telefone deve possuir 10 ou 11 dígitos numéricos.',
        ]);
    }
}
