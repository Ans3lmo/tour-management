<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Tour Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <main class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        <section class="flex items-center justify-center bg-white p-8">

            <div class="w-full max-w-sm">

                <img
                    src="{{ asset('images/coinpel-logo.svg') }}"
                    alt="Logo COINPEL"
                    class="w-55 mx-auto"
                >

                <form method="POST" action="{{ route('login.authenticate') }}" class="flex flex-col gap-5 mt-10">
                        @csrf
                        @if ($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 rounded-lg p-3 text-sm">
                                {{ $errors->first() }}
                </div>
                        @endif

                    <div class="flex flex-col gap-2">
                        <label for="email">E-mail</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Digite seu e-mail"
                            value="{{ old('email') }}"
                            class="border border-gray-300 rounded-lg p-3"
                            required
                        >
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="password">Senha</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Digite sua senha"
                            class="border border-gray-300 rounded-lg p-3"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="bg-primary text-white rounded-lg p-3 font-semibold cursor-pointer hover:bg-brand"
                    >
                        Entrar      
                    </button>

                </form>

            </div>

        </section>

        <section class="hidden lg:flex bg-primary items-end justify-center">

            <img
                src="{{ asset('images/tour-bus.svg') }}"
                alt="Ilustração de ônibus turístico"
                class="w-full object-contain opacity-20"
            >

        </section>

    </main>

</body>

</html>