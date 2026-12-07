<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberPro | Meu Perfil</title>

    <style>
        html {
            background-color: #edf3fc;
            color-scheme: light;
        }

        html.dark {
            background-color: #080f1d;
            color-scheme: dark;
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

<body class="min-h-screen bg-[#edf3fc] text-[#10264a] transition-colors dark:bg-[#080f1d] dark:text-white">

    <header class="border-b border-blue-100 bg-white dark:border-slate-800 dark:bg-[#101b2e]">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-6 py-5">

            <a href="{{ route('barber.dashboard') }}"
               class="text-2xl font-black tracking-tight text-[#10264a] dark:text-white">
                Barber<span class="text-blue-600">Pro</span>
            </a>

            <div class="flex flex-wrap items-center gap-3">

                <button type="button"
                    data-theme-toggle
                    class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800 transition hover:bg-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300 dark:hover:bg-slate-700">
                    Alternar tema
                </button>

                <a href="{{ route('barber.dashboard') }}"
                   class="rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50 dark:border-slate-700 dark:text-blue-300 dark:hover:bg-slate-800">
                    ← Voltar ao painel
                </a>

            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-6 py-10">

        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400">
                Minha conta
            </p>

            <h1 class="mt-2 text-3xl font-black">
                Meu perfil
            </h1>

            <p class="mt-2 text-slate-500 dark:text-slate-400">
                Atualize suas informações pessoais e mantenha sua conta em dia.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-950/40">
                <p class="mb-2 font-bold text-red-700 dark:text-red-400">
                    Verifique os seguintes erros:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-600 dark:text-red-300">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('barber.profile.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-8">

            @csrf
            @method('PUT')

            {{-- Foto de perfil --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

                <h2 class="mb-5 text-lg font-bold">
                    Foto de perfil
                </h2>

                <div class="flex flex-col items-center gap-5 sm:flex-row">

                    @if ($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}"
                             alt="Foto do barbeiro"
                             class="h-28 w-28 rounded-full border-4 border-blue-600 object-cover">
                    @else
                        <div class="flex h-28 w-28 items-center justify-center rounded-full border-4 border-blue-600 bg-blue-50 text-4xl font-black text-blue-700 dark:bg-slate-800 dark:text-blue-400">
                            {{ strtoupper(substr($user->first_name ?? $user->name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="flex-1">
                        <label for="photo"
                               class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Escolher nova foto
                        </label>

                        <input type="file"
                               name="photo"
                               id="photo"
                               accept="image/*"
                               class="block w-full rounded-xl border border-blue-100 bg-blue-50/50 p-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-700 file:px-4 file:py-2 file:font-bold file:text-white hover:file:bg-blue-800 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">

                        <p class="mt-2 text-xs text-slate-400 dark:text-slate-500">
                            Formatos de imagem permitidos. Tamanho máximo: 2 MB.
                        </p>
                    </div>

                </div>
            </section>

            {{-- Informações pessoais --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

                <h2 class="mb-5 text-lg font-bold">
                    Informações pessoais
                </h2>

                <div class="grid gap-5 sm:grid-cols-2">

                    <div>
                        <label for="first_name"
                               class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Nome
                        </label>

                        <input type="text"
                               id="first_name"
                               name="first_name"
                               value="{{ old('first_name', $user->first_name) }}"
                               required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">
                    </div>

                    <div>
                        <label for="last_name"
                               class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Sobrenome
                        </label>

                        <input type="text"
                               id="last_name"
                               name="last_name"
                               value="{{ old('last_name', $user->last_name) }}"
                               required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">
                    </div>

                    <div>
                        <label for="email"
                               class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            E-mail
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">
                    </div>

                    <div>
                        <label for="phone"
                               class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Telefone
                        </label>

                        <input type="text"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="(00) 00000-0000"
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">
                    </div>

                </div>
            </section>

            {{-- Segurança --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

                <h2 class="mb-2 text-lg font-bold">
                    Segurança
                </h2>

                <p class="mb-5 text-sm text-slate-500 dark:text-slate-400">
                    Se não quiser alterar sua senha, deixe os campos abaixo vazios.
                </p>

                <div class="grid gap-5 sm:grid-cols-2">

                    <div>
                        <label for="password"
                               class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Nova senha
                        </label>

                        <input type="password"
                               id="password"
                               name="password"
                               autocomplete="new-password"
                               placeholder="Mínimo de 8 caracteres"
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">
                    </div>

                    <div>
                        <label for="password_confirmation"
                               class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-300">
                            Confirmar nova senha
                        </label>

                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               autocomplete="new-password"
                               placeholder="Digite novamente"
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">
                    </div>

                </div>
            </section>

            {{-- Botões --}}
            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                <a href="{{ route('barber.dashboard') }}"
                   class="rounded-xl border border-blue-200 px-6 py-3 text-center font-bold text-blue-700 transition hover:bg-blue-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                    Cancelar
                </a>

                <button type="submit"
                        class="rounded-xl bg-blue-700 px-8 py-3 font-black text-white transition hover:bg-blue-800">
                    Salvar alterações
                </button>

            </div>

        </form>

    </main>

</body>
</html>
