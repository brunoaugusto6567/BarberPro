<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha fila - BarberPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">

<header class="border-b border-slate-800 bg-slate-900">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
        <a href="{{ route('client.dashboard') }}"
           class="text-xl font-bold text-blue-400">BarberPro</a>

        <a href="{{ route('client.dashboard') }}"
           class="text-sm text-slate-300 hover:text-white">
            Voltar ao painel
        </a>
    </div>
</header>

<main class="mx-auto max-w-3xl px-6 py-10">

    <div class="mb-8">
        <p class="text-sm font-semibold uppercase tracking-wider text-blue-400">
            Acompanhamento
        </p>
        <h1 class="mt-2 text-3xl font-bold">Minha fila</h1>
        <p class="mt-2 text-slate-400">
            Acompanhe sua posição e o andamento do atendimento.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-green-800 bg-green-950 p-4 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl border border-red-800 bg-red-950 p-4 text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-800 bg-red-950 p-4 text-red-300">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Fila atual --}}
    @if (!$queueEntry)
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-8 text-center">
            <h2 class="text-xl font-semibold">Você não está em uma fila</h2>
            <p class="mt-2 text-slate-400">
                Escolha uma barbearia e um barbeiro para entrar na fila.
            </p>

            <a href="{{ route('client.dashboard') }}"
               class="mt-6 inline-block rounded-xl bg-blue-600 px-6 py-3 font-semibold hover:bg-blue-500">
                Encontrar barbeiro
            </a>
        </div>
    @else
        @php
            $statusLabels = [
                'waiting' => 'Aguardando atendimento',
                'in_service' => 'Seu atendimento está em andamento',
                'skipped' => 'Você foi passado na fila',
            ];

            $statusLabel = $statusLabels[$queueEntry->status] ?? 'Status desconhecido';
        @endphp

        <section class="rounded-2xl border border-slate-800 bg-slate-900 p-6">

            <div class="flex flex-col items-center border-b border-slate-800 pb-7 text-center">
                <p class="text-sm text-slate-400">Sua posição atual</p>

                <div class="mt-3 flex h-28 w-28 items-center justify-center rounded-full border-4 border-blue-500 bg-blue-950">
                    <span class="text-5xl font-bold text-blue-400">
                        {{ $queueEntry->position }}
                    </span>
                </div>

                <p class="mt-4 text-lg font-semibold">{{ $statusLabel }}</p>
                <p class="mt-1 text-sm text-slate-400">
                    Posição registrada na fila
                </p>
            </div>

            <div class="grid gap-5 py-6 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-slate-400">Barbearia</p>
                    <p class="mt-1 font-semibold">
                        {{ $queueEntry->barberShift->barbershop->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Barbeiro</p>
                    <p class="mt-1 font-semibold">
                        {{ $queueEntry->barberShift->barber->first_name }}
                        {{ $queueEntry->barberShift->barber->last_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Serviço escolhido</p>
                    <p class="mt-1 font-semibold">
                        {{ $queueEntry->service?->name ?? 'Serviço indisponível' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Valor</p>
                    <p class="mt-1 font-semibold text-blue-400">
                        @if ($queueEntry->service)
                            R$ {{ number_format((float) $queueEntry->service->price, 2, ',', '.') }}
                        @else
                            Não disponível
                        @endif
                    </p>
                </div>
            </div>

            <div class="rounded-xl bg-slate-800 p-4">
                <p class="text-sm font-semibold text-slate-200">Atenção</p>
                <p class="mt-1 text-sm leading-relaxed text-slate-400">
                    Acompanhe sua posição e fique próximo da barbearia.
                    Quando chegar sua vez, esteja disponível para o atendimento.
                </p>
            </div>
        </section>
    @endif

    {{-- Avaliação do atendimento --}}
    @if ($pendingReview)
        <section class="mt-8 rounded-2xl border border-blue-800 bg-slate-900 p-6">

            <p class="text-sm font-semibold uppercase tracking-wider text-blue-400">
                Atendimento finalizado
            </p>

            <h2 class="mt-2 text-2xl font-bold">
                Como foi sua experiência?
            </h2>

            <p class="mt-2 text-sm text-slate-400">
                Avalie o atendimento realizado em
                {{ $pendingReview->barberShift->barbershop->name }}.
            </p>

            <div class="mt-5 rounded-xl bg-slate-800 p-4">
                <p class="font-semibold">
                    {{ $pendingReview->barberShift->barber->first_name }}
                    {{ $pendingReview->barberShift->barber->last_name }}
                </p>

                <p class="mt-1 text-sm text-slate-400">
                    {{ $pendingReview->service?->name ?? 'Serviço indisponível' }}
                </p>
            </div>

            <form method="POST"
                  action="{{ route('client.review.store', $pendingReview->id) }}"
                  class="mt-6">

                @csrf

                <label class="block font-semibold">
                    Sua nota
                </label>

                <div class="mt-3 flex flex-row-reverse justify-end gap-2">
                    @for ($star = 5; $star >= 1; $star--)
                        <input
                            type="radio"
                            id="star-{{ $star }}"
                            name="rating"
                            value="{{ $star }}"
                            class="peer sr-only"
                            required
                        >

                        <label
                            for="star-{{ $star }}"
                            class="cursor-pointer text-4xl text-slate-600 transition hover:text-yellow-400 peer-checked:text-yellow-400"
                            title="{{ $star }} estrelas">
                            ★
                        </label>
                    @endfor
                </div>

                <p class="mt-2 text-xs text-slate-400">
                    De 1 estrela (ruim) até 5 estrelas (excelente).
                </p>

                <label for="comment" class="mt-6 block font-semibold">
                    Comentário (opcional)
                </label>

                <textarea
                    id="comment"
                    name="comment"
                    rows="4"
                    maxlength="1000"
                    placeholder="Conte como foi sua experiência..."
                    class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-800 p-4 text-white outline-none focus:border-blue-500"
                ></textarea>

                <button
                    type="submit"
                    class="mt-5 w-full rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-500">
                    Enviar avaliação
                </button>

            </form>
        </section>
    @endif

</main>

</body>
</html>
