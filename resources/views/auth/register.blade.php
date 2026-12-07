<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta | BarberPro</title>

    <style>
        html {
            background-color: #080f1d;
            color-scheme: dark;
        }

        html:not(.dark) {
            background-color: #edf3fc;
            color-scheme: light;
        }
    </style>

    <script>
        (function () {
            let tema = 'dark';

            try {
                tema = localStorage.getItem('barberpro-tema') || 'dark';
            } catch (erro) {
                tema = 'dark';
            }

            document.documentElement.classList.toggle('dark', tema === 'dark');
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-[#edf3fc] px-4 py-10 text-[#10264a] transition-colors dark:bg-[#080f1d] dark:text-white">

    <main class="w-full max-w-xl">

        <div class="mb-6 flex justify-end">
            <button
                type="button"
                data-theme-toggle
                class="rounded-lg border border-blue-200 bg-white px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50 dark:border-slate-700 dark:bg-slate-900 dark:text-blue-300 dark:hover:bg-slate-800"
            >
                ☼ Alternar tema
            </button>
        </div>

        <section class="rounded-2xl border border-blue-100 bg-white p-8 shadow-xl dark:border-slate-800 dark:bg-slate-900">

            <div class="mb-8 text-center">

                <h1 class="text-4xl font-extrabold tracking-tight text-[#10264a] dark:text-white">
                    Barber<span class="text-blue-600 dark:text-blue-400">Pro</span>
                </h1>

                <div class="mx-auto mt-3 h-1 w-16 rounded-full bg-blue-600"></div>

                <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">
                    Crie sua conta e faça parte da experiência.
                </p>

            </div>

            <h2 class="text-xl font-bold text-[#10264a] dark:text-white">
                Criar conta
            </h2>

            <p class="mb-6 mt-2 text-sm text-slate-500 dark:text-slate-400">
                Escolha como deseja utilizar a plataforma.
            </p>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                    <ul class="list-inside list-disc space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/cadastro') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="role" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Tipo de conta
                    </label>

                    <select name="role" id="role" required
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                        <option value="client" {{ old('role', 'client') == 'client' ? 'selected' : '' }}>Cliente</option>
                        <option value="barber" {{ old('role') == 'barber' ? 'selected' : '' }}>Barbeiro</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="first_name" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                            Nome
                        </label>

                        <input type="text" id="first_name" name="first_name"
                            value="{{ old('first_name') }}" required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                    </div>

                    <div>
                        <label for="last_name" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                            Sobrenome
                        </label>

                        <input type="text" id="last_name" name="last_name"
                            value="{{ old('last_name') }}" required
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                    </div>
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        E-mail
                    </label>

                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}" required
                        placeholder="seuemail@exemplo.com"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500 dark:focus:ring-blue-900">
                </div>

                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Telefone (opcional)
                    </label>

                    <input type="text" id="phone" name="phone"
                        value="{{ old('phone') }}"
                        placeholder="(00) 00000-0000"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500 dark:focus:ring-blue-900">
                </div>

                <div id="location-fields" class="space-y-4">

                    <div>
                        <label for="state" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                            Estado
                        </label>

                        <select name="state" id="state"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">

                            <option value="">Selecione seu estado</option>

                            @php
                                $states = [
                                    'Acre', 'Alagoas', 'Amapá', 'Amazonas',
                                    'Bahia', 'Ceará', 'Distrito Federal',
                                    'Espírito Santo', 'Goiás', 'Maranhão',
                                    'Mato Grosso', 'Mato Grosso do Sul',
                                    'Minas Gerais', 'Pará', 'Paraíba', 'Paraná',
                                    'Pernambuco', 'Piauí', 'Rio de Janeiro',
                                    'Rio Grande do Norte', 'Rio Grande do Sul',
                                    'Rondônia', 'Roraima', 'Santa Catarina',
                                    'São Paulo', 'Sergipe', 'Tocantins',
                                ];
                            @endphp

                            @foreach ($states as $state)
                                <option value="{{ $state }}"
                                    {{ old('state') == $state ? 'selected' : '' }}>
                                    {{ $state }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="city" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Cidade
                            </label>

                            <input type="text" id="city" name="city"
                                value="{{ old('city') }}"
                                placeholder="Digite sua cidade"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500 dark:focus:ring-blue-900">
                        </div>

                        <div>
                            <label for="neighborhood" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                Bairro
                            </label>

                            <input type="text" id="neighborhood" name="neighborhood"
                                value="{{ old('neighborhood') }}"
                                placeholder="Digite seu bairro"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500 dark:focus:ring-blue-900">
                        </div>
                    </div>

                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Senha
                    </label>

                    <input type="password" id="password" name="password" required
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Confirmar senha
                    </label>

                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-blue-600 px-4 py-3 font-bold text-white shadow-md transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                    Criar minha conta
                </button>
            </form>

            <div class="mt-7 border-t border-slate-100 pt-6 text-center dark:border-slate-800">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Já possui uma conta?
                </p>

                <a href="{{ route('login') }}"
                    class="mt-2 inline-block font-bold text-blue-600 transition hover:text-blue-700 hover:underline dark:text-blue-400 dark:hover:text-blue-300">
                    Entrar na minha conta
                </a>
            </div>

        </section>

        <footer class="mt-6 text-center text-xs text-slate-400 dark:text-slate-600">
            © {{ date('Y') }} BarberPro. Todos os direitos reservados.
        </footer>

    </main>

    <script>
        const role = document.getElementById('role');
        const locationFields = document.getElementById('location-fields');
        const locationInputs = locationFields.querySelectorAll('input, select');

        function updateFields() {
            const isClient = role.value === 'client';

            locationFields.style.display = isClient ? 'block' : 'none';

            locationInputs.forEach(input => {
                input.required = isClient;
                input.disabled = !isClient;
            });
        }

        role.addEventListener('change', updateFields);
        updateFields();
    </script>

</body>
</html>
