<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avaliações - BarberPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-950 text-white">

    <header class="border-b border-slate-800 bg-slate-900">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
            <a href="{{ route('client.dashboard') }}"
               class="text-xl font-bold text-blue-400">
                BarberPro
            </a>

            <a href="{{ route('client.dashboard') }}"
               class="text-sm text-slate-300 hover:text-white">
                Voltar às barbearias
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">

        <a href="{{ route('client.dashboard') }}"
           class="text-sm text-blue-400 hover:text-blue-300">
            ← Voltar
        </a>

        <section class="mt-6 rounded-2xl border border-slate-800 bg-slate-900 p-6">
            <p class="text-sm font-medium uppercase tracking-wider text-blue-400">
                Avaliações
            </p>

            <h1 class="mt-2 text-3xl font-bold">
                {{ $barbershop->name }}
            </h1>

            <p class="mt-2 text-sm text-slate-400">
                {{ $barbershop->neighborhood }},
                {{ $barbershop->city }} - {{ $barbershop->state }}
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-4">
                <div>
                    <div class="text-4xl font-bold text-yellow-400">
                        {{ $averageRating !== null ? number_format((float) $averageRating, 1, ',', '.') : '—' }}
                    </div>

                    <div class="mt-1 text-yellow-400">
                        ★★★★★
                    </div>
                </div>

                <div>
                    <p class="font-semibold text-white">
                        {{ $reviewsCount }}
                        {{ $reviewsCount === 1 ? 'avaliação' : 'avaliações' }}
                    </p>

                    <p class="text-sm text-slate-400">
                        Média das notas dos clientes
                    </p>
                </div>
            </div>
        </section>

        <section class="mt-8">
            <h2 class="mb-5 text-xl font-bold">
                Comentários dos clientes
            </h2>

            @forelse ($reviews as $review)
                <article class="mb-4 rounded-xl border border-slate-800 bg-slate-900 p-5">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="font-semibold">
                                {{ $review->client->first_name ?? 'Cliente' }}
                            </h3>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $review->created_at->format('d/m/Y') }}
                            </p>
                        </div>

                        <div class="text-lg text-yellow-400">
                            {{ str_repeat('★', $review->rating) }}<span class="text-slate-600">{{ str_repeat('★', 5 - $review->rating) }}</span>
                        </div>
                    </div>

                    @if ($review->queueEntry && $review->queueEntry->service)
                        <p class="mt-3 text-xs text-blue-400">
                            Serviço: {{ $review->queueEntry->service->name }}
                        </p>
                    @endif

                    @if ($review->comment)
                        <p class="mt-3 leading-relaxed text-slate-300">
                            {{ $review->comment }}
                        </p>
                    @else
                        <p class="mt-3 text-sm italic text-slate-500">
                            Cliente não deixou um comentário.
                        </p>
                    @endif

                </article>
            @empty
                <div class="rounded-xl border border-slate-800 bg-slate-900 p-8 text-center">
                    <div class="text-4xl">★</div>

                    <h3 class="mt-3 font-semibold">
                        Ainda não existem avaliações
                    </h3>

                    <p class="mt-2 text-sm text-slate-400">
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
