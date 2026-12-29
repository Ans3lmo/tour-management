@extends('layouts.app')

@section('title', 'Novo veículo')

@section('content')

    <h1 class="text-3xl font-bold text-gray-800">
        Novo veículo
    </h1>

    <p class="text-gray-500 mt-2 mb-6">
        Preencha os dados para cadastrar um veículo.
    </p>

    <div class="bg-white rounded-lg shadow-sm p-6 max-w-3xl">

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('vehicles.store') }}">

            @csrf

            @include('vehicles.form')

            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8">

                <a href="{{ route('vehicles.index') }}"
                    class="border border-gray-300 px-5 py-3 rounded-lg text-center hover:bg-gray-100">
                    Cancelar
                </a>

                <button type="submit" class="bg-primary hover:bg-brand text-white px-5 py-3 rounded-lg cursor-pointer">
                    Cadastrar veículo
                </button>

            </div>

        </form>

    </div>

@endsection
