@extends('layouts.app')

@section('title', 'Viagens')

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Viagens
            </h1>

            <p class="text-gray-500 mt-2">
                Gerencie as viagens cadastradas no sistema.
            </p>
        </div>

        <a href="{{ route('trips.create') }}"
            class="bg-primary hover:bg-brand text-white px-5 py-3 rounded-lg text-center font-medium">
            + Nova viagem
        </a>

    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-x-auto">

        <table class="w-full text-left whitespace-nowrap">

            <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                <tr>
                    <th class="p-4">Origem</th>
                    <th class="p-4">Destino</th>
                    <th class="p-4">Partida</th>
                    <th class="p-4">Chegada</th>
                    <th class="p-4">Veículo</th>
                    <th class="p-4">Motorista</th>
                    <th class="p-4 text-center">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($trips as $trip)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">

                        <td class="p-4">{{ $trip->origin }}</td>

                        <td class="p-4">{{ $trip->destination }}</td>

                        <td class="p-4">
                            {{ $trip->departure_at->format('d/m/Y H:i') }}
                        </td>

                        <td class="p-4">
                            {{ $trip->arrival_at->format('d/m/Y H:i') }}
                        </td>

                        <td class="p-4">
                            {{ $trip->vehicle->model }}

                            <span class="block text-sm text-gray-500">
                                {{ $trip->vehicle->plate }}
                            </span>
                        </td>

                        <td class="p-4">
                            {{ $trip->driver->name }}
                        </td>

                        <td class="p-4">

                            <div class="flex items-center justify-center gap-4">

                                <a href="{{ route('trips.edit', $trip) }}" title="Editar viagem" aria-label="Editar viagem"
                                    class="text-primary hover:text-brand">

                                    <i data-lucide="pencil" class="w-5 h-5"></i>

                                </a>

                                <form method="POST" action="{{ route('trips.destroy', $trip) }}"
                                    onsubmit="return confirm('Tem certeza que deseja excluir esta viagem?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" title="Excluir viagem" aria-label="Excluir viagem"
                                        class="text-red-600 hover:text-red-800 cursor-pointer">

                                        <i data-lucide="trash-2" class="w-5 h-5"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">
                            Nenhuma viagem cadastrada.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

@endsection
