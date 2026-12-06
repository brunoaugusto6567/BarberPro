<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar fila - BarberPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">

<header class="border-b border-slate-800 bg-slate-900">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
        <a href="{{ route('barber.dashboard') }}"
           class="text-xl font-bold text-blue-400">BarberPro</a>

        <a href="{{ route('barber.dashboard') }}"
           class="text-sm text-slate-300 hover:text-white">
            Voltar ao painel
        </a>
    </div>
</header>

<main class="mx-auto max-w-5xl px-6 py-10">

    <h1 class="text-3xl font-bold">Gerenciar fila</h1>
    <p class="mt-2 text-slate-400">
        Acompanhe os clientes que aguardam atendimento.
    </p>

    @if (session('success'))
        <div class="mt-6 rounded-xl border border-green-800 bg-green-950 p-4 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-6 rounded-xl border border-red-800 bg-red-950 p-4 text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if (!$barberShift)
        <div class="mt-8 rounded-2xl border border-slate-800 bg-slate-900 p-8 text-center">
            <h2 class="text-xl font-semibold">Nenhum expediente ativo</h2>
            <p class="mt-2 text-slate-400">
                Inicie seu expediente para visualizar a fila.
            </p>
        </div>
    @else
        <div class="mt-8 rounded-2xl border border-slate-800 bg-slate-900 p-6">
            <p class="text-sm text-slate-400">Barbearia</p>
            <h2 class="mt-1 text-xl font-bold">
                {{ $barberShift->barbershop->name }}
            </h2>

            @if ($barberShift->status === 'paused')
                <p class="mt-3 text-yellow-400">
                    Expediente pausado:
                    {{ $barberShift->pause_reason }}
                </p>
            @endif
        </div>

        @php
            $currentService = $queueEntries->firstWhere('status', 'in_service');
            $firstWaiting = $queueEntries
                ->whereIn('status', ['waiting', 'skipped'])
                ->sortBy('position')
                ->first();
        @endphp

        @if ($currentService)
            <div class="mt-6 rounded-2xl border border-green-800 bg-green-950/40 p-6">
                <p class="text-sm text-green-400">Atendimento em andamento</p>
                <h2 class="mt-2 text-xl font-bold">
                    {{ $currentService->client->first_name }}
                    {{ $currentService->client->last_name }}
                </h2>
                <p class="mt-1 text-slate-300">
                    {{ $currentService->service?->name ?? 'Serviço indisponível' }}
                </p>

                <form method="POST" action="{{ route('barber.queue.finish') }}" class="mt-5">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-500">
                        Atendimento finalizado
                    </button>
                </form>
            </div>
        @elseif ($firstWaiting && $barberShift->status === 'active')
            <div class="mt-6 rounded-2xl border border-blue-800 bg-blue-950/30 p-6">
                <p class="text-sm text-blue-300">Próximo cliente</p>
                <h2 class="mt-2 text-xl font-bold">
                    {{ $firstWaiting->client->first_name }}
                    {{ $firstWaiting->client->last_name }}
                </h2>
                <p class="mt-1 text-slate-300">
                    {{ $firstWaiting->service?->name ?? 'Serviço indisponível' }}
                </p>

                <form method="POST" action="{{ route('barber.queue.start') }}" class="mt-5">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-500">
                        Iniciar atendimento
                    </button>
                </form>

                <div class="mt-5 rounded-xl bg-slate-900 p-4">
                    <p class="text-sm text-slate-300">
                        O cliente tem 3 minutos para chegar quando chega ao primeiro lugar da fila.
                    </p>

                    <p class="mt-2 text-lg font-bold text-yellow-400"
                       id="countdown"
                       data-start="{{ $firstWaiting->turn_started_at?->timestamp ?? '' }}">
                        Calculando tempo...
                    </p>

                    <form method="POST" action="{{ route('barber.queue.skip') }}" class="mt-3">
                        @csrf
                        <button id="skip-button" type="submit" disabled
                            class="w-full cursor-not-allowed rounded-xl bg-orange-600/40 px-5 py-3 font-semibold text-white">
                            Passar cliente
                        </button>
                    </form>
                </div>
            </div>
        @elseif ($barberShift->status === 'paused')
            <div class="mt-6 rounded-2xl border border-yellow-800 bg-yellow-950/30 p-6 text-yellow-300">
                O expediente está pausado. Retome-o no painel para continuar os atendimentos.
            </div>
        @endif

        <div class="mt-8 flex items-center justify-between">
            <h2 class="text-xl font-bold">Clientes na fila</h2>
            <span class="rounded-full bg-blue-950 px-4 py-2 text-sm text-blue-300">
                {{ $queueEntries->count() }} clientes
            </span>
        </div>

        @forelse ($queueEntries as $entry)
            <div class="mt-4 rounded-2xl border border-slate-800 bg-slate-900 p-5">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-950 text-xl font-bold text-blue-400">
                            {{ $entry->position }}
                        </div>

                        <div>
                            <h3 class="font-semibold">
                                {{ $entry->client->first_name }}
                                {{ $entry->client->last_name }}
                            </h3>

                            <p class="text-sm text-slate-400">
                                {{ $entry->service?->name ?? 'Serviço indisponível' }}
                            </p>
                        </div>
                    </div>

                    <div class="text-sm">
                        @if ($entry->status === 'waiting')
                            <span class="text-yellow-400">Aguardando</span>
                        @elseif ($entry->status === 'in_service')
                            <span class="text-green-400">Em atendimento</span>
                        @elseif ($entry->status === 'skipped')
                            <span class="text-orange-400">Passado na fila</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="mt-4 rounded-2xl border border-slate-800 bg-slate-900 p-8 text-center">
                <p class="text-slate-400">
                    Ainda não existem clientes nesta fila.
                </p>
            </div>
        @endforelse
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
                return;
            }

            const elapsed = Math.floor(Date.now() / 1000) - startedAt;
            const remaining = Math.max(0, 180 - elapsed);

            if (remaining <= 0) {
                countdown.textContent = 'Prazo de 3 minutos concluído.';
                skipButton.disabled = false;
                skipButton.classList.remove('cursor-not-allowed', 'bg-orange-600/40');
                skipButton.classList.add('bg-orange-600', 'hover:bg-orange-500');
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
</script>

</body>
</html>
