<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | BarberPro</title>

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

<body class="flex min-h-screen items-center justify-center bg-[#edf3fc] px-4 py-10 text-[#10264a] transition-colors dark:bg-[#080f1d] dark:text-white">

    <main class="w-full max-w-md">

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
                    Bem-vindo de volta!
                </p>

            </div>

            <h2 class="text-xl font-bold text-[#10264a] dark:text-white">
                Entrar na sua conta
            </h2>

            <p class="mb-6 mt-2 text-sm text-slate-500 dark:text-slate-400">
                Informe seus dados para continuar.
            </p>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        E-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="seuemail@exemplo.com"
                        required
                        autofocus
                        autocomplete="email"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500 dark:focus:ring-blue-900"
                    >
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Senha
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Digite sua senha"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500 dark:focus:ring-blue-900"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-600 px-4 py-3 font-bold text-white shadow-md transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 dark:focus:ring-offset-slate-900"
                >
                    Entrar na conta
                </button>
            </form>

            <div class="mt-7 border-t border-slate-100 pt-6 text-center dark:border-slate-800">

                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Ainda não possui uma conta?
                </p>

                <a
                    href="{{ route('register') }}"
                    class="mt-2 inline-block font-bold text-blue-600 transition hover:text-blue-700 hover:underline dark:text-blue-400 dark:hover:text-blue-300"
                >
                    Criar minha conta
                </a>

            </div>

        </section>

        <footer class="mt-6 text-center text-xs text-slate-400 dark:text-slate-600">
            © {{ date('Y') }} BarberPro. Todos os direitos reservados.
        </footer>

    </main>

</body>
</html>
