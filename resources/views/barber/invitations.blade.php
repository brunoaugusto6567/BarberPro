<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convites recebidos | BarberPro</title>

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

            <div>
                <a href="{{ route('barber.dashboard') }}"
                   class="text-2xl font-black tracking-tight text-[#10264a] dark:text-white">
                    Barber<span class="text-blue-600">Pro</span>
                </a>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Convites para participar de equipes
                </p>
            </div>

            <button type="button"
                    data-theme-toggle
                    class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800 transition hover:bg-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300 dark:hover:bg-slate-700">
                Alternar tema
            </button>

        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">

        <a href="{{ route('barber.dashboard') }}"
           class="text-sm font-semibold text-blue-700 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
            ← Voltar ao painel
        </a>

        <div class="mt-6">
            <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                Sua equipe
            </p>

            <h1 class="mt-2 text-3xl font-black">
                Convites recebidos
            </h1>

            <p class="mt-2 text-slate-500 dark:text-slate-400">
                Veja os convites enviados por outras barbearias.
            </p>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="mt-8 space-y-5">

            @forelse ($invitations as $invitation)

                <article class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition hover:border-blue-300 dark:border-slate-800 dark:bg-[#101b2e] dark:hover:border-blue-700">

                    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

                        <div class="flex items-start gap-4">

                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-2xl dark:bg-slate-800">
                                ✂️
                            </div>

                            <div class="min-w-0">
                                <h2 class="text-xl font-bold">
                                    {{ $invitation->barbershop->name }}
                                </h2>

                                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                                    Convidado por:
                                    <span class="font-semibold text-[#10264a] dark:text-slate-200">
                                        {{ $invitation->inviter->first_name }}
                                        {{ $invitation->inviter->last_name }}
                                    </span>
                                </p>

                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                    {{ $invitation->barbershop->neighborhood }},
                                    {{ $invitation->barbershop->city }} -
                                    {{ $invitation->barbershop->state }}
                                </p>

                                <span class="mt-3 inline-block rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                    Convite pendente
                                </span>
                            </div>

                        </div>

                        <div class="flex flex-wrap gap-3">

                            <form method="POST"
                                  action="{{ route('barber.invitations.accept', $invitation->id) }}">
                                @csrf

                                <button type="submit"
                                        class="rounded-xl bg-blue-700 px-5 py-3 font-semibold text-white transition hover:bg-blue-800">
                                    Aceitar convite
                                </button>
                            </form>

                            <form method="POST"
                                  action="{{ route('barber.invitations.decline', $invitation->id) }}">
                                @csrf

                                <button type="submit"
                                        class="rounded-xl border border-slate-200 px-5 py-3 font-semibold text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                    Recusar
                                </button>
                            </form>

                        </div>

                    </div>

                </article>

            @empty

                <div class="rounded-2xl border border-dashed border-blue-200 bg-white p-10 text-center dark:border-slate-700 dark:bg-[#101b2e]">

                    <div class="text-4xl">📨</div>

                    <h2 class="mt-4 text-xl font-bold">
                        Nenhum convite recebido
                    </h2>

                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-500 dark:text-slate-400">
                        Quando uma barbearia convidar você para sua equipe,
                        o convite aparecerá aqui.
                    </p>

                    <a href="{{ route('barber.dashboard') }}"
                       class="mt-6 inline-block rounded-xl bg-blue-700 px-5 py-3 font-semibold text-white transition hover:bg-blue-800">
                        Voltar ao painel
                    </a>

                </div>

            @endforelse

        </div>

    </main>

</body>
</html>
