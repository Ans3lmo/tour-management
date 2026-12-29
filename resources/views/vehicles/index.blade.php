@extends('layouts.app')

@section('title', 'Veículos')

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Veículos
            </h1>

            <p class="text-gray-500 mt-2">
                Gerencie os veículos cadastrados no sistema.
            </p>
        </div>

        <a href="{{ route('vehicles.create') }}"
            class="bg-primary hover:bg-brand text-white px-5 py-3 rounded-lg text-center font-medium">
            + Novo veículo
        </a>

    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-x-auto">

        <table class="w-full text-left whitespace-nowrap">

            <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                <tr>
                    <th class="p-4">Placa</th>
                    <th class="p-4">Marca</th>
                    <th class="p-4">Modelo</th>
                    <th class="p-4">Capacidade</th>
                    <th class="p-4 text-center">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($vehicles as $vehicle)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">

                        <td class="p-4">{{ $vehicle->plate }}</td>

                        <td class="p-4">{{ $vehicle->brand }}</td>

                        <td class="p-4">{{ $vehicle->model }}</td>

                        <td class="p-4">
                            {{ $vehicle->capacity }} passageiros
                        </td>

                        <td class="p-4">

                            <div class="flex items-center justify-center gap-4">

                                <a href="{{ route('vehicles.edit', $vehicle) }}" title="Editar veículo"
                                    aria-label="Editar veículo" class="text-primary hover:text-brand">

                                    <i data-lucide="pencil" class="w-5 h-5"></i>

                                </a>

                                <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}"
                                    onsubmit="return confirm('Tem certeza que deseja excluir este veículo?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" title="Excluir veículo" aria-label="Excluir veículo"
                                        class="text-red-600 hover:text-red-800 cursor-pointer">

                                        <i data-lucide="trash-2" class="w-5 h-5"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">
                            Nenhum veículo cadastrado.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

@endsection
