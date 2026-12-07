<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha barbearia | BarberPro</title>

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

<body class="min-h-screen bg-[#edf3fc] text-[#10264a] transition-colors dark:bg-[#080f1d] dark:text-white">

    <header class="border-b border-blue-100 bg-white dark:border-slate-800 dark:bg-[#101b2d]">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-5">

            <a href="{{ route('barber.dashboard') }}"
               class="text-2xl font-black tracking-tight text-[#10264a] dark:text-white">
                Barber<span class="text-blue-600 dark:text-blue-400">Pro</span>
            </a>

            <div class="flex items-center gap-3">
                <button type="button"
                        data-theme-toggle
                        class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300 dark:hover:bg-slate-700">
                    Alternar tema
                </button>

                <a href="{{ route('barber.dashboard') }}"
                   class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Voltar ao painel
                </a>
            </div>

        </div>
    </header>

    <main class="mx-auto max-w-5xl px-5 py-10">

        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400">
                Área do barbeiro
            </p>

            <h1 class="mt-2 text-3xl font-black tracking-tight">
                Minha barbearia
            </h1>

            <p class="mt-2 text-[#61738f] dark:text-slate-400">
                Consulte as informações da barbearia e da equipe da qual você faz parte.
            </p>
        </div>

        <section class="overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-sm dark:border-slate-800 dark:bg-[#101b2d]">

            @if($barbershop->photo)
                <img
                    src="{{ asset('storage/' . $barbershop->photo) }}"
                    alt="Foto da barbearia"
                    class="h-64 w-full object-cover"
                >
            @else
                <div class="flex h-56 items-center justify-center bg-blue-50 dark:bg-slate-800">
                    <span class="text-6xl">✂️</span>
                </div>
            @endif

            <div class="p-6 sm:p-8">

                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-black">
                            {{ $barbershop->name }}
                        </h2>

                        <p class="mt-2 text-sm text-[#61738f] dark:text-slate-400">
                            Barbearia da sua equipe
                        </p>
                    </div>

                    <span class="rounded-full bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                        Barbeiro convidado
                    </span>
                </div>

                @if($barbershop->description)
                    <p class="mt-5 leading-relaxed text-[#61738f] dark:text-slate-300">
                        {{ $barbershop->description }}
                    </p>
                @endif

                <div class="mt-8 grid gap-4 sm:grid-cols-2">

                    <div class="rounded-2xl border border-blue-100 bg-[#f5f8fe] p-5 dark:border-slate-700 dark:bg-[#17253b]">
                        <p class="text-sm font-medium text-[#61738f] dark:text-slate-400">
                            Cidade
                        </p>

                        <p class="mt-2 font-bold text-[#10264a] dark:text-white">
                            {{ $barbershop->city ?? 'Não informado' }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-blue-100 bg-[#f5f8fe] p-5 dark:border-slate-700 dark:bg-[#17253b]">
                        <p class="text-sm font-medium text-[#61738f] dark:text-slate-400">
                            Endereço
                        </p>

                        <p class="mt-2 font-bold text-[#10264a] dark:text-white">
                            {{ $barbershop->address ?? 'Não informado' }}
                        </p>
                    </div>

                </div>

                <div class="mt-8 rounded-2xl border border-blue-100 bg-blue-50 p-5 dark:border-blue-900/60 dark:bg-blue-500/10">
                    <div class="flex items-start gap-3">
                        <span class="text-xl">ℹ️</span>

                        <div>
                            <h3 class="font-bold text-blue-800 dark:text-blue-300">
                                Você faz parte desta equipe
                            </h3>

                            <p class="mt-1 text-sm leading-relaxed text-blue-700 dark:text-blue-200/80">
                                Você foi convidado para trabalhar nesta barbearia como barbeiro. Para gerenciar os dados do estabelecimento, entre em contato com o responsável.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </main>

</body>
</html>
