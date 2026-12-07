<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avaliações - BarberPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-900 transition-colors dark:bg-slate-950 dark:text-white">

    <header class="border-b border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-6 py-5">

            <a href="{{ route('client.dashboard') }}"
               class="text-xl font-bold text-blue-600 dark:text-blue-400">
                BarberPro
            </a>

            <div class="flex flex-wrap items-center gap-3">
                <button type="button"
                        data-theme-toggle
                        class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                    Alternar tema
                </button>

                <a href="{{ route('client.dashboard') }}"
                   class="text-sm font-medium text-slate-600 transition hover:text-blue-600 dark:text-slate-300 dark:hover:text-blue-400">
                    Voltar às barbearias
                </a>
            </div>

        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">

        <a href="{{ route('client.dashboard') }}"
           class="text-sm font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
            ← Voltar
        </a>

        <!-- RESUMO DA BARBEARIA -->
        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                Avaliações
            </p>

            <h1 class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">
                {{ $barbershop->name }}
            </h1>

            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                {{ $barbershop->neighborhood }},
                {{ $barbershop->city }} - {{ $barbershop->state }}
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-5">

                <div class="rounded-xl bg-blue-50 px-6 py-4 dark:bg-blue-950/50">
                    <div class="text-4xl font-bold text-blue-700 dark:text-blue-400">
                        {{ $averageRating !== null ? number_format((float) $averageRating, 1, ',', '.') : '—' }}
                    </div>

                    <div class="mt-1 text-lg text-blue-500">
                        ★★★★★
                    </div>
                </div>

                <div>
                    <p class="font-semibold text-slate-900 dark:text-white">
                        {{ $reviewsCount }}
                        {{ $reviewsCount === 1 ? 'avaliação' : 'avaliações' }}
                    </p>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Média das notas dos clientes
                    </p>
                </div>

            </div>
        </section>

        <!-- COMENTÁRIOS -->
        <section class="mt-8">

            <h2 class="mb-5 text-xl font-bold text-slate-900 dark:text-white">
                Comentários dos clientes
            </h2>

            @forelse ($reviews as $review)

                <article class="mb-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="flex flex-wrap items-center justify-between gap-3">

                        <div>
                            <h3 class="font-semibold text-slate-900 dark:text-white">
                                {{ $review->client->first_name ?? 'Cliente' }}
                            </h3>

                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                {{ $review->created_at->format('d/m/Y') }}
                            </p>
                        </div>

                        <div class="text-lg text-blue-500">
                            {{ str_repeat('★', $review->rating) }}<span class="text-slate-300 dark:text-slate-700">{{ str_repeat('★', 5 - $review->rating) }}</span>
                        </div>

                    </div>

                    @if ($review->queueEntry && $review->queueEntry->service)
                        <p class="mt-3 text-xs font-medium text-blue-600 dark:text-blue-400">
                            Serviço: {{ $review->queueEntry->service->name }}
                        </p>
                    @endif

                    @if ($review->comment)
                        <p class="mt-3 leading-relaxed text-slate-700 dark:text-slate-300">
                            {{ $review->comment }}
                        </p>
                    @else
                        <p class="mt-3 text-sm italic text-slate-400 dark:text-slate-500">
                            Cliente não deixou um comentário.
                        </p>
                    @endif

                </article>

            @empty

                <div class="rounded-xl border border-slate-200 bg-white p-8 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">

                    <div class="text-4xl text-blue-500">★</div>

                    <h3 class="mt-3 font-semibold text-slate-900 dark:text-white">
                        Ainda não existem avaliações
                    </h3>

                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Quando os clientes avaliarem os atendimentos,
                        os comentários aparecerão aqui.
                    </p>

                </div>

            @endforelse

            <div class="mt-6">
                {{ $reviews->links() }}
            </div>

        </section>

    </main>

</body>
</html>
