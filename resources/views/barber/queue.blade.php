<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar fila | BarberPro</title>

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

<main class="mx-auto max-w-5xl px-6 py-10">

    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
            Atendimento
        </p>

        <h1 class="mt-2 text-3xl font-black">
            Gerenciar fila
        </h1>

        <p class="mt-2 text-slate-500 dark:text-slate-400">
            Acompanhe os clientes que aguardam atendimento.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if (!$barberShift)

        <div class="rounded-2xl border border-dashed border-blue-200 bg-white p-10 text-center dark:border-slate-700 dark:bg-[#101b2e]">
            <div class="text-4xl">🕒</div>

            <h2 class="mt-4 text-xl font-bold">
                Nenhum expediente ativo
            </h2>

            <p class="mt-2 text-slate-500 dark:text-slate-400">
                Inicie seu expediente para visualizar a fila.
            </p>

            <a href="{{ route('barber.dashboard') }}"
               class="mt-6 inline-block rounded-xl bg-blue-700 px-5 py-3 font-semibold text-white transition hover:bg-blue-800">
                Ir para o painel
            </a>
        </div>

    @else

        {{-- Informações da barbearia --}}
        <section class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl dark:bg-slate-800">
                    ✂️
                </div>

                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Barbearia
                    </p>

                    <h2 class="text-xl font-bold">
                        {{ $barberShift->barbershop->name }}
                    </h2>
                </div>
            </div>

            @if ($barberShift->status === 'paused')
                <div class="mt-5 rounded-xl border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800 dark:border-yellow-900 dark:bg-yellow-950/30 dark:text-yellow-300">
                    <strong>Expediente pausado:</strong>
                    {{ $barberShift->pause_reason }}
                </div>
            @else
                <div class="mt-5 inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-2 text-xs font-bold text-green-700 dark:bg-green-950/40 dark:text-green-400">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    Expediente ativo
                </div>
            @endif

        </section>

        @php
            $currentService = $queueEntries->firstWhere('status', 'in_service');

            $firstWaiting = $queueEntries
                ->whereIn('status', ['waiting', 'skipped'])
                ->sortBy('position')
                ->first();
        @endphp

        {{-- Atendimento em andamento --}}
        @if ($currentService)

            <section class="mt-6 rounded-2xl border border-green-200 bg-white p-6 shadow-sm dark:border-green-900 dark:bg-[#101b2e]">

                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-xl dark:bg-green-950/50">
                        ✓
                    </span>

                    <div>
                        <p class="text-sm font-bold text-green-700 dark:text-green-400">
                            Atendimento em andamento
                        </p>

                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Cliente atual
                        </p>
                    </div>
                </div>

                <h2 class="mt-5 text-2xl font-bold">
                    {{ $currentService->client->first_name }}
                    {{ $currentService->client->last_name }}
                </h2>

                <p class="mt-2 text-slate-500 dark:text-slate-400">
                    Serviço:
                    {{ $currentService->service?->name ?? 'Serviço indisponível' }}
                </p>

                <form method="POST"
                      action="{{ route('barber.queue.finish') }}"
                      class="mt-6">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-xl bg-green-600 px-5 py-4 font-bold text-white transition hover:bg-green-700">
                        ✓ Finalizar atendimento
                    </button>
                </form>

            </section>

        {{-- Próximo cliente --}}
        @elseif ($firstWaiting && $barberShift->status === 'active')

            <section class="mt-6 rounded-2xl border border-blue-200 bg-white p-6 shadow-sm dark:border-blue-900 dark:bg-[#101b2e]">

                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl dark:bg-blue-950/50">
                        👤
                    </span>

                    <div>
                        <p class="text-sm font-bold text-blue-700 dark:text-blue-400">
                            Próximo cliente
                        </p>

                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Primeiro da fila
                        </p>
                    </div>
                </div>

                <h2 class="mt-5 text-2xl font-bold">
                    {{ $firstWaiting->client->first_name }}
                    {{ $firstWaiting->client->last_name }}
                </h2>

                <p class="mt-2 text-slate-500 dark:text-slate-400">
                    Serviço:
                    {{ $firstWaiting->service?->name ?? 'Serviço indisponível' }}
                </p>

                <form method="POST"
                      action="{{ route('barber.queue.start') }}"
                      class="mt-6">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-xl bg-blue-700 px-5 py-4 font-bold text-white transition hover:bg-blue-800">
                        Iniciar atendimento
                    </button>
                </form>

                {{-- Cronômetro --}}
                <div class="mt-6 rounded-2xl border border-blue-100 bg-blue-50/70 p-5 dark:border-slate-700 dark:bg-slate-900">

                    <div class="flex items-center gap-3">
                        <span class="text-2xl">⏱️</span>

                        <div>
                            <h3 class="font-bold">
                                Tempo de espera
                            </h3>

                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                O cliente tem 3 minutos para chegar.
                            </p>
                        </div>
                    </div>

                    <p class="mt-5 text-2xl font-black text-blue-700 dark:text-blue-400"
                       id="countdown"
                       data-start="{{ $firstWaiting->turn_started_at?->timestamp ?? '' }}">
                        Calculando tempo...
                    </p>

                    <form method="POST"
                          action="{{ route('barber.queue.skip') }}"
                          class="mt-4">
                        @csrf

                        <button id="skip-button"
                                type="submit"
                                disabled
                                class="w-full cursor-not-allowed rounded-xl bg-slate-300 px-5 py-3 font-bold text-slate-500 transition dark:bg-slate-700 dark:text-slate-400">
                            Passar cliente
                        </button>
                    </form>

                    <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                        Essa opção será liberada quando os 3 minutos terminarem.
                    </p>

                </div>

            </section>

        @elseif ($barberShift->status === 'paused')

            <div class="mt-6 rounded-2xl border border-yellow-200 bg-yellow-50 p-6 text-yellow-800 dark:border-yellow-900 dark:bg-yellow-950/30 dark:text-yellow-300">
                <h2 class="font-bold">Expediente pausado</h2>

                <p class="mt-2 text-sm">
                    Retome seu expediente no painel para continuar os atendimentos.
                </p>
            </div>

        @endif

        {{-- Lista de clientes --}}
        <section class="mt-10">

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                <div>
                    <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                        Organização
                    </p>

                    <h2 class="mt-1 text-xl font-bold">
                        Clientes na fila
                    </h2>
                </div>

                <span class="rounded-full bg-blue-100 px-4 py-2 text-sm font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                    {{ $queueEntries->count() }} clientes
                </span>

            </div>

            @forelse ($queueEntries as $entry)

                <article class="mb-4 rounded-2xl border border-blue-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                        <div class="flex items-center gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-lg font-black text-blue-700 dark:bg-slate-800 dark:text-blue-400">
                                {{ $entry->position }}
                            </div>

                            <div class="min-w-0">
                                <h3 class="font-bold">
                                    {{ $entry->client->first_name }}
                                    {{ $entry->client->last_name }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                    {{ $entry->service?->name ?? 'Serviço indisponível' }}
                                </p>
                            </div>

                        </div>

                        <div>
                            @if ($entry->status === 'waiting')
                                <span class="inline-block rounded-full bg-yellow-50 px-3 py-2 text-xs font-bold text-yellow-700 dark:bg-yellow-950/40 dark:text-yellow-400">
                                    Aguardando
                                </span>

                            @elseif ($entry->status === 'in_service')
                                <span class="inline-block rounded-full bg-green-50 px-3 py-2 text-xs font-bold text-green-700 dark:bg-green-950/40 dark:text-green-400">
                                    Em atendimento
                                </span>

                            @elseif ($entry->status === 'skipped')
                                <span class="inline-block rounded-full bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">
                                    Passado na fila
                                </span>
                            @endif
                        </div>

                    </div>

                </article>

            @empty

                <div class="rounded-2xl border border-dashed border-blue-200 bg-white p-8 text-center dark:border-slate-700 dark:bg-[#101b2e]">
                    <div class="text-3xl">👥</div>

                    <p class="mt-3 font-semibold">
                        Ainda não existem clientes nesta fila.
                    </p>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Quando um cliente entrar na fila, ele aparecerá aqui.
                    </p>
                </div>

            @endforelse

        </section>

    @endif

</main>

<script>
    const countdown = document.getElementById('countdown');
    const skipButton = document.getElementById('skip-button');

    if (countdown && skipButton) {
        const startedAt = Number(countdown.dataset.start);

        function updateCountdown() {
            if (!startedAt) {
                countdown.textContent = 'Aguardando início da contagem...';
                skipButton.disabled = true;
                return;
            }

            const elapsed = Math.floor(Date.now() / 1000) - startedAt;
            const remaining = Math.max(0, 180 - elapsed);

            if (remaining <= 0) {
                countdown.textContent = 'Prazo de 3 minutos concluído.';

                skipButton.disabled = false;

                skipButton.classList.remove(
                    'cursor-not-allowed',
                    'bg-slate-300',
                    'text-slate-500',
                    'dark:bg-slate-700',
                    'dark:text-slate-400'
                );

                skipButton.classList.add(
                    'bg-blue-700',
                    'text-white',
                    'hover:bg-blue-800'
                );

                return;
            }

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;

            countdown.textContent =
                `Tempo restante: ${minutes}:${String(seconds).padStart(2, '0')}`;

            skipButton.disabled = true;
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

    // Atualiza a fila automaticamente a cada 15 segundos.
    setInterval(() => {
        if (!document.hidden) {
            window.location.reload();
        }
    }, 15000);
</script>

</body>
</html>
