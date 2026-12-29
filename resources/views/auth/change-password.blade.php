<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinir senha | Tour Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <main class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        <section class="flex items-center justify-center bg-white p-8">

            <div class="w-full max-w-sm">

                <img
                    src="{{ asset('images/coinpel-logo.svg') }}"
                    alt="Símbolo COINPEL"
                    class="w-55 mx-auto mb-2"
                >

                <div class= "relative bg-white rounded-md shadow-lg p-6">

                    <form method="POST" action="{{ route('logout') }}"
                          class="absolute top-3 right-4">

                        @csrf

                        <button
                            type="submit"
                            aria-label="Sair do sistema"
                            title="Sair do sistema"
                            class="text-gray-400 hover:text-gray-700 text-xl cursor-pointer"
                        >
                            &times;
                        </button>

                    </form>

                    <h1 class="font-semibold text-gray-800">
                        Crie uma nova senha:
                    </h1>

                    <p class="text-sm text-gray-500 mt-2">
                        No seu primeiro acesso é necessário trocar a senha
                        provisória. É obrigatório que a senha tenha no mínimo
                        8 caracteres.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('password.update') }}"
                        class="flex flex-col gap-4 mt-4"
                    >

                        @csrf

                        @if ($errors->any())
                            <div class="bg-red-50 border border-red-300 text-red-700 rounded-md p-3 text-sm">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="flex flex-col gap-2">

                            <label for="password" class="text-sm text-gray-500">
                                Nova senha:
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                autocomplete="new-password"
                                class="border border-gray-300 rounded-sm p-2"
                                required
                                minlength="8"
                            >

                        </div>

                        <div class="flex flex-col gap-2">

                            <label for="password_confirmation" class="text-sm text-gray-500">
                                Repetir senha:
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                autocomplete="new-password"
                                class="border border-gray-300 rounded-sm p-2"
                                required
                                minlength="8"
                            >

                        </div>

                        <button
                            type="submit"
                            class="bg-primary text-white rounded-md p-2 mt-2 cursor-pointer hover:bg-brand"
                        >
                            Confirmar
                        </button>

                    </form>

                </div>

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