@extends('layouts.app')

@section('title', 'Motoristas')

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Motoristas
            </h1>

            <p class="text-gray-500 mt-2">
                Gerencie os motoristas cadastrados no sistema.
            </p>
        </div>

        <a href="{{ route('drivers.create') }}"
            class="bg-primary hover:bg-brand text-white px-5 py-3 rounded-lg text-center font-medium">
            + Novo motorista
        </a>

    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-x-auto">

        <table class="w-full text-left whitespace-nowrap">

            <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                <tr>
                    <th class="p-4">Nome</th>
                    <th class="p-4">CPF</th>
                    <th class="p-4">CNH</th>
                    <th class="p-4">Telefone</th>
                    <th class="p-4 text-center">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($drivers as $driver)

                    <tr class="border-b border-gray-100 hover:bg-gray-50">

                        <td class="p-4">{{ $driver->name }}</td>
                        <td class="p-4">{{ $driver->cpf }}</td>
                        <td class="p-4">{{ $driver->license_number }}</td>
                        <td class="p-4">{{ $driver->phone }}</td>

                        <td class="p-4">

                            <div class="flex items-center justify-center gap-4">

                                <a href="{{ route('drivers.edit', $driver) }}"
                                    title="Editar motorista"
                                    aria-label="Editar motorista"
                                    class="text-primary hover:text-brand">

                                    <i data-lucide="pencil" class="w-5 h-5"></i>

                                </a>

                                <form method="POST"
                                    action="{{ route('drivers.destroy', $driver) }}"
                                    onsubmit="return confirm('Tem certeza que deseja excluir este motorista?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        title="Excluir motorista"
                                        aria-label="Excluir motorista"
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
                            Nenhum motorista cadastrado.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

@endsection