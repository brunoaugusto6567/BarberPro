<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu perfil | BarberPro</title>

    <style>
        html {
            background-color: #080f1d;
            color-scheme: dark;
        }

        html:not(.dark) {
            background-color: #f1f5f9;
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

            document.documentElement.classList.toggle(
                'dark',
                tema === 'dark'
            );
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-900 transition-colors dark:bg-slate-950 dark:text-white">

<div class="flex min-h-screen flex-col lg:flex-row">

    <aside class="flex w-full flex-col bg-[#071b35] text-white lg:min-h-screen lg:w-60 lg:shrink-0">

        <div class="flex items-center justify-between border-b border-white/10 px-6 py-5 lg:justify-center lg:py-7">
            <img src="{{ asset('images/barberpro-logo.png') }}"
                 alt="BarberPro"
                 class="h-14 w-auto max-w-[190px] object-contain">
            <span class="text-sm text-blue-200 lg:hidden">Meu perfil</span>
        </div>

        <nav class="flex flex-wrap gap-2 p-3 lg:flex-col lg:p-4">

            <a href="{{ route('client.dashboard') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-blue-100 transition hover:bg-white/10">
                <span class="text-lg">⌂</span>
                Início
            </a>

            <a href="{{ route('client.queue.my') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-blue-100 transition hover:bg-white/10">
                <span class="text-lg">☷</span>
                Minha fila
            </a>

            <a href="{{ route('client.profile.edit') }}"
               class="flex items-center gap-3 rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white">
                <span class="text-lg">●</span>
                Meu perfil
            </a>

        </nav>

        <div class="mt-auto hidden border-t border-white/10 p-4 lg:block">
            <div class="flex items-center gap-3 rounded-lg bg-white/5 p-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-500 font-bold text-white">
                    {{ strtoupper(substr($user->first_name ?? $user->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">{{ $user->first_name }}</p>
                    <p class="text-xs text-blue-200">Cliente</p>
                </div>
            </div>
        </div>

    </aside>

    <main class="min-w-0 flex-1">

        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-white px-6 py-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">

            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">BarberPro</p>
                <p class="font-semibold text-slate-900 dark:text-white">Configurações da conta</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">

                <button type="button"
                        data-theme-toggle
                        class="inline-flex items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 dark:border-blue-800 dark:bg-blue-950 dark:text-blue-300 dark:hover:bg-blue-900">
                    <span>☼</span>
                    Alternar tema
                </button>

                <a href="{{ route('client.dashboard') }}"
                   class="rounded-lg border border-blue-200 px-5 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50 dark:border-blue-800 dark:text-blue-300 dark:hover:bg-blue-950">
                    ← Voltar ao painel
                </a>

            </div>
        </header>

        <div class="mx-auto max-w-5xl p-5 sm:p-8">

            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white sm:text-3xl">
                    Meu perfil
                </h1>

                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    Gerencie suas informações pessoais e sua conta.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700 dark:border-green-900 dark:bg-green-950/50 dark:text-green-300">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/50 dark:text-red-300">
                    <p class="mb-2 font-semibold">Verifique os seguintes campos:</p>

                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('client.profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">

                @csrf
                @method('PUT')

                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 pb-4 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Foto de perfil</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Personalize sua identificação na plataforma.
                        </p>
                    </div>

                    <div class="mt-5 flex flex-col items-center gap-5 sm:flex-row">

                        @if ($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}"
                                 alt="Foto de perfil"
                                 class="h-28 w-28 rounded-full border-4 border-blue-100 object-cover dark:border-slate-700">
                        @else
                            <div class="flex h-28 w-28 items-center justify-center rounded-full border-4 border-blue-100 bg-blue-50 text-4xl font-bold text-blue-600 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-400">
                                {{ strtoupper(substr($user->first_name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="w-full">
                            <label for="photo" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-white">
                                Escolher nova foto
                            </label>

                            <input type="file" name="photo" id="photo" accept="image/*"
                                   class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-blue-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">

                            <p class="mt-2 text-xs text-slate-400 dark:text-slate-500">
                                JPG, PNG ou WEBP. Tamanho máximo: 2 MB.
                            </p>
                        </div>

                    </div>
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 pb-4 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Dados pessoais</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Atualize suas informações de cadastro.
                        </p>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">

                        <div>
                            <label for="first_name" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-slate-200">Nome</label>
                            <input type="text" id="first_name" name="first_name"
                                   value="{{ old('first_name', $user->first_name) }}" required
                                   class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                        </div>

                        <div>
                            <label for="last_name" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-slate-200">Sobrenome</label>
                            <input type="text" id="last_name" name="last_name"
                                   value="{{ old('last_name', $user->last_name) }}" required
                                   class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-slate-200">E-mail</label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email', $user->email) }}" required
                                   class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                        </div>

                        <div>
                            <label for="phone" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-slate-200">Telefone</label>
                            <input type="text" id="phone" name="phone"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="(00) 00000-0000"
                                   class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-500 dark:focus:ring-blue-900">
                        </div>

                    </div>
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 pb-4 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Localização</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Essas informações ajudam a encontrar barbearias próximas.
                        </p>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">

                        <div>
                            <label for="state" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-slate-200">Estado</label>
                            <select id="state" name="state" required
                                    class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                                <option value="">Selecione seu estado</option>

                                @foreach ([
                                    'Acre', 'Alagoas', 'Amapá', 'Amazonas',
                                    'Bahia', 'Ceará', 'Distrito Federal',
                                    'Espírito Santo', 'Goiás', 'Maranhão',
                                    'Mato Grosso', 'Mato Grosso do Sul',
                                    'Minas Gerais', 'Pará', 'Paraíba', 'Paraná',
                                    'Pernambuco', 'Piauí', 'Rio de Janeiro',
                                    'Rio Grande do Norte', 'Rio Grande do Sul',
                                    'Rondônia', 'Roraima', 'Santa Catarina',
                                    'São Paulo', 'Sergipe', 'Tocantins'
                                ] as $state)
                                    <option value="{{ $state }}" @selected(old('state', $user->state) === $state)>
                                        {{ $state }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="city" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-slate-200">Cidade</label>
                            <input type="text" id="city" name="city"
                                   value="{{ old('city', $user->city) }}" required
                                   class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="neighborhood" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-slate-200">Bairro</label>
                            <input type="text" id="neighborhood" name="neighborhood"
                                   value="{{ old('neighborhood', $user->neighborhood) }}" required
                                   class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:ring-blue-900">
                        </div>

                    </div>
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="border-b border-slate-100 pb-4 dark:border-slate-800">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Segurança</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Deixe os campos abaixo vazios caso não queira alterar sua senha.
                        </p>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">

                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-slate-200">Nova senha</label>
                            <input type="password" id="password" name="password"
                                   autocomplete="new-password" minlength="8"
                                   placeholder="Mínimo de 8 caracteres"
                                   class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-500 dark:focus:ring-blue-900">
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-slate-200">Confirmar nova senha</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   autocomplete="new-password" minlength="8"
                                   placeholder="Repita a nova senha"
                                   class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder-slate-500 dark:focus:ring-blue-900">
                        </div>

                    </div>
                </section>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a href="{{ route('client.dashboard') }}"
                       class="rounded-lg border border-slate-300 bg-white px-6 py-3 text-center font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-8 py-3 font-bold text-white shadow-sm transition hover:bg-blue-700">
                        Salvar alterações
                    </button>

                </div>

            </form>

            <footer class="mt-10 border-t border-slate-200 py-5 text-center text-xs text-slate-400 dark:border-slate-800 dark:text-slate-500">
                © {{ date('Y') }} BarberPro. Todos os direitos reservados.
            </footer>

        </div>

    </main>

</div>

</body>
</html>
