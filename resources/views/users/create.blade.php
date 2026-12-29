@extends('layouts.app')

@section('title', 'Novo usuário')

@section('content')

    <h1 class="text-3xl font-bold text-gray-800">
        Novo usuário
    </h1>

    <p class="text-gray-500 mt-2 mb-6">
        Cadastre um novo administrador do sistema.
    </p>

    <div class="bg-white rounded-lg shadow-sm p-6 max-w-3xl">

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}">

            @csrf

            @include('users.form')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">

                <div class="flex flex-col gap-2">
                    <label for="password" class="font-medium text-gray-700">
                        Senha provisória
                    </label>

                    <input type="password" id="password" name="password" placeholder="Mínimo de 8 caracteres"
                        autocomplete="new-password" minlength="8" maxlength="72"
                        class="border border-gray-300 rounded-lg p-3" required>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="password_confirmation" class="font-medium text-gray-700">
                        Confirmar senha
                    </label>

                    <input type="password" id="password_confirmation" name="password_confirmation"
                        autocomplete="new-password" minlength="8" maxlength="72"
                        class="border border-gray-300 rounded-lg p-3" required>
                </div>

            </div>

            <div class="bg-purple-50 text-primary text-sm p-4 rounded-lg mt-6">
                O administrador deverá alterar sua senha provisória
                obrigatoriamente no primeiro acesso ao sistema.
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8">

                <a href="{{ route('users.index') }}"
                    class="border border-gray-300 px-5 py-3 rounded-lg text-center hover:bg-gray-100">
                    Cancelar
                </a>

                <button type="submit" class="bg-primary hover:bg-brand text-white px-5 py-3 rounded-lg cursor-pointer">
                    Cadastrar usuário
                </button>

            </div>

        </form>

    </div>

@endsection
