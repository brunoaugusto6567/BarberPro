<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberPro | Painel do Cliente</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-white">

    <header class="border-b border-zinc-800 px-8 py-5">
        <h1 class="text-2xl font-bold text-amber-500">BarberPro</h1>
        <p class="text-sm text-zinc-400">Área do Cliente</p>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">

        <h2 class="text-3xl font-bold">
            Olá, {{ auth()->user()->first_name }}!
        </h2>

        <p class="mt-2 text-zinc-400">
            Encontre barbearias e barbeiros disponíveis na sua região.
        </p>

        <section class="mt-10">
            <h3 class="text-xl font-bold text-amber-500">
                Barbearias da sua região
            </h3>

            @forelse ($barbershops as $barbershop)
                <div class="mt-5 rounded-xl border border-zinc-800 bg-zinc-900 p-6">

                    <div class="flex flex-col gap-5 sm:flex-row">
                        @if ($barbershop->photo)
                            <img
                                src="{{ asset('storage/' . $barbershop->photo) }}"
                                alt="{{ $barbershop->name }}"
                                class="h-40 w-full rounded-xl object-cover sm:w-56"
                            >
                        @endif

                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-3">
                                <h4 class="text-xl font-bold">
                                    {{ $barbershop->name }}
                                </h4>

                                <span class="rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-400">
                                    {{ $barbershop->proximity_label }}
                                </span>
                            </div>

                            {{-- Avaliação da barbearia --}}
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                @if ($barbershop->reviews_count > 0)
                                    <span class="text-lg tracking-wider text-amber-400">
                                        @for ($star = 1; $star <= 5; $star++)
                                            {{ $star <= round($barbershop->average_rating) ? '★' : '☆' }}
                                        @endfor
                                    </span>

                                    <span class="font-semibold text-white">
                                        {{ number_format($barbershop->average_rating, 1, ',', '.') }}
                                    </span>

                                    <span class="text-sm text-zinc-400">
                                        ({{ $barbershop->reviews_count }}
                                        {{ $barbershop->reviews_count === 1 ? 'avaliação' : 'avaliações' }})
                                    </span>
                                @else
                                    <span class="text-sm text-zinc-500">
                                        Ainda sem avaliações
                                    </span>
                                @endif
                            </div>

                            {{-- Botão para visualizar avaliações --}}
                            <a href="{{ route('client.barbershop.reviews', $barbershop->id) }}"
                               class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-amber-400 transition hover:text-amber-300">
                                ★ Ver avaliações e comentários →
                            </a>

                            <p class="mt-3 text-sm text-zinc-400">
                                {{ $barbershop->state }} →
                                {{ $barbershop->city }} →
                                {{ $barbershop->neighborhood }}
                            </p>

                            <p class="mt-1 text-sm text-zinc-400">
                                {{ $barbershop->street }}
                            </p>

                            <div class="mt-5 border-t border-zinc-800 pt-4">
                                <h5 class="font-semibold">Barbeiros</h5>

                                @forelse ($barbershop->barberShifts as $shift)
                                    <div class="mt-3 rounded-lg bg-zinc-800 p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-3">
                                            <div>
                                                <p class="font-medium">
                                                    {{ $shift->barber->first_name }}
                                                    {{ $shift->barber->last_name }}
                                                </p>

                                                @if ($shift->status === 'active')
                                                    <p class="mt-1 text-sm font-medium text-green-400">
                                                        ● Expediente ativo
                                                    </p>
                                                @elseif ($shift->status === 'paused')
                                                    <p class="mt-1 text-sm font-medium text-yellow-400">
                                                        ● Em pausa
                                                    </p>

                                                    <p class="mt-1 text-sm text-zinc-400">
                                                        Motivo: {{ $shift->pause_reason ?: 'Pausa temporária' }}
                                                    </p>
                                                @endif
                                            </div>

                                            @if ($shift->status === 'active')
                                                <a href="{{ route('client.queue.services', $shift->id) }}"
                                                    class="inline-block rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400">
                                                    Escolher barbeiro →
                                                </a>
                                            @else
                                                <span class="rounded-lg bg-zinc-700 px-4 py-2 text-sm text-zinc-400">
                                                    Indisponível
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="mt-3 text-sm text-zinc-500">
                                        Nenhum barbeiro disponível neste momento.
                                    </p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="mt-5 rounded-xl border border-dashed border-zinc-700 bg-zinc-900 p-8 text-center">
                    <h4 class="text-lg font-semibold">
                        Nenhuma barbearia encontrada
                    </h4>

                    <p class="mt-2 text-sm text-zinc-400">
                        Ainda não encontramos barbearias cadastradas no seu bairro.
                    </p>
                </div>
            @endforelse
        </section>

        <form action="{{ route('logout') }}" method="POST" class="mt-10">
            @csrf
            <button type="submit"
                class="rounded-lg bg-amber-500 px-6 py-3 font-semibold text-black hover:bg-amber-400">
                Sair da conta
            </button>
        </form>

    </main>

</body>
</html>
