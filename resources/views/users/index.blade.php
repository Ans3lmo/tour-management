@extends('layouts.app')

@section('title', 'Usuários')

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Usuários
            </h1>

            <p class="text-gray-500 mt-2">
                Gerencie os administradores do sistema.
            </p>
        </div>

        <a href="{{ route('users.create') }}"
            class="bg-primary hover:bg-brand text-white px-5 py-3 rounded-lg text-center font-medium">
            + Novo usuário
        </a>

    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-x-auto">

        <table class="w-full text-left whitespace-nowrap">

            <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                <tr>
                    <th class="p-4">Nome</th>
                    <th class="p-4">E-mail</th>
                    <th class="p-4">Status da senha</th>
                    <th class="p-4 text-center">Ações</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($users as $user)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">

                        <td class="p-4">{{ $user->name }}</td>
                        <td class="p-4">{{ $user->email }}</td>

                        <td class="p-4">

                            @if ($user->must_change_password)
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                    Pendente
                                </span>
                            @else
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Redefinida
                                </span>
                            @endif

                        </td>

                        <td class="p-4">

                            <div class="flex items-center justify-center gap-4">

                                <a href="{{ route('users.edit', $user) }}" title="Editar usuário"
                                    aria-label="Editar usuário" class="text-primary hover:text-brand">

                                    <i data-lucide="pencil" class="w-5 h-5"></i>

                                </a>

                                @if ($user->id !== Auth::id())
                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                        onsubmit="return confirm('Tem certeza que deseja excluir este usuário?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" title="Excluir usuário" aria-label="Excluir usuário"
                                            class="text-red-600 hover:text-red-800 cursor-pointer">

                                            <i data-lucide="trash-2" class="w-5 h-5"></i>

                                        </button>

                                    </form>
                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-500">
                            Nenhum usuário cadastrado.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

@endsection
