<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Tour Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <aside class="bg-primary text-white w-full lg:w-64 p-6 flex flex-col">

            <h1 class="text-2xl font-bold text-center">
                COINPEL
            </h1>

            <p class="text-sm text-gray-300 text-center mt-2">
                Tour Management
            </p>


            <nav class="flex flex-col gap-3 mt-10">

                <a href="{{ route('trips.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10">

                    <i data-lucide="map-pin" class="w-5 h-5"></i>
                    Viagens

                </a>

                <a href="{{ route('vehicles.index') }}"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10">

                    <i data-lucide="bus" class="w-5 h-5"></i>
                    Veículos

                </a>

                <a href="{{ route('drivers.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10">

                    <i data-lucide="contact" class="w-5 h-5"></i>
                    Motoristas

                </a>

                <a href="{{ route('users.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-white/10">

                    <i data-lucide="users" class="w-5 h-5"></i>
                    Usuários

                </a>

            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-10">

                @csrf

                <button type="submit"
                    class="flex items-center justify-center gap-3 w-full bg-white/10 hover:bg-white/20 p-3 rounded-lg cursor-pointer">

                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    Sair

                </button>
            </form>

        </aside>

        <main class="flex-1 min-w-0 p-4 md:p-8">

            <header class="flex justify-between items-center border-b border-gray-300 pb-4 mb-6">

                <p class="text-gray-500">
                    Painel administrativo
                </p>

                <span class="font-semibold text-primary">
                    {{ Auth::user()->name }}
                </span>

            </header>

            @if (session('success'))
                <div role="status" class="bg-green-100 text-green-800 border border-green-200 rounded-lg p-4 mb-6">

                    {{ session('success') }}

                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="bg-red-100 text-red-800 border border-red-200 rounded-lg p-4 mb-6">

                    {{ session('error') }}

                </div>
            @endif

            @yield('content')

        </main>

    </div>

</body>

</html>
