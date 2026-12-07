<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1d">
    <title>BarberPro | Painel do Cliente</title>

    <style>
        html {
            background: #080f1d;
            color-scheme: dark;
        }

        html:not(.dark) {
            background: #edf3fc;
            color-scheme: light;
        }
    </style>

    <!-- Aplica o tema antes do carregamento do CSS -->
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

<body class="min-h-screen bg-[#edf3fc] text-[#10264a] transition-colors duration-300 dark:bg-[#080f1d] dark:text-slate-100">

<div class="flex min-h-screen flex-col lg:flex-row">

    <!-- MENU LATERAL -->
    <aside class="flex w-full flex-col bg-[#071b35] text-white lg:min-h-screen lg:w-60 lg:shrink-0">

        <div class="flex items-center justify-between border-b border-white/10 px-6 py-5 lg:justify-center lg:py-7">
            <img
                src="{{ asset('images/barberpro-logo.png') }}"
                alt="BarberPro"
                class="h-14 w-auto max-w-[190px] object-contain"
            >
            <span class="text-sm text-blue-200 lg:hidden">Área do Cliente</span>
        </div>

        <nav class="flex flex-wrap gap-2 p-3 lg:flex-col lg:p-4">

            <a href="#inicio"
               class="flex items-center gap-3 rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white">
                <span class="text-lg">⌂</span>
                Início
            </a>

            <a href="{{ route('client.queue.my') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-blue-100 transition hover:bg-white/10">
                <span class="text-lg">☷</span>
                Minha fila
            </a>

            <a href="{{ route('client.profile.edit') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-blue-100 transition hover:bg-white/10">
                <span class="text-lg">●</span>
                Meu perfil
            </a>

            <button
                type="button"
                data-theme-toggle
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-left text-sm text-blue-100 transition hover:bg-white/10"
            >
                <span class="text-lg">☾</span>
                Alternar tema
            </button>

        </nav>

        <!-- USUÁRIO -->
        <div class="mt-auto hidden border-t border-white/10 p-4 lg:block">

            <div class="flex items-center gap-3 rounded-lg bg-white/5 p-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-500 font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->first_name ?? auth()->user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">
                        {{ auth()->user()->first_name }}
                    </p>
                    <p class="text-xs text-blue-200">Cliente</p>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf

                <button
                    type="submit"
                    class="w-full rounded-lg px-3 py-2 text-left text-sm text-blue-200 transition hover:bg-white/10 hover:text-white"
                >
                    ↪ Sair da conta
                </button>
            </form>

        </div>

    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main id="inicio" class="min-w-0 flex-1">

        <!-- CABEÇALHO -->
        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-blue-100 bg-white px-6 py-4 shadow-sm dark:border-slate-800 dark:bg-[#101b2d]">

            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    BarberPro
                </p>

                <p class="font-semibold text-[#10264a] dark:text-white">
                    Painel do Cliente
                </p>
            </div>

            <div class="flex items-center gap-3">

                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-[#10264a] dark:text-white">
                        {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
                    </p>

                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Minha conta
                    </p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full border border-blue-100 bg-blue-50 font-bold text-blue-700 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300">
                    {{ strtoupper(substr(auth()->user()->first_name ?? auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="mx-auto max-w-7xl p-5 sm:p-8">

            <!-- BOAS-VINDAS -->
            <section class="flex flex-wrap items-center justify-between gap-4">

                <div>

                    <h1 class="text-2xl font-bold text-[#10264a] dark:text-white sm:text-3xl">
                        Olá, {{ auth()->user()->first_name }}!
                    </h1>

                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Encontre barbearias e profissionais disponíveis na sua região.
                    </p>

                    <p class="mt-3 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-green-500"></span>
                        Informações atualizadas automaticamente
                    </p>

                </div>

                <a
                    href="{{ route('client.queue.my') }}"
                    class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                >
                    Minha fila →
                </a>

            </section>

            <!-- INDICADORES -->
            <section class="mt-8 grid gap-4 sm:grid-cols-2">

                <div class="flex items-center gap-4 rounded-xl border border-blue-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-[#101b2d]">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl text-blue-600 dark:bg-blue-950 dark:text-blue-300">
                        ✂
                    </div>

                    <div>
                        <p class="text-2xl font-bold text-[#10264a] dark:text-white">
                            {{ $barbershops->count() }}
                        </p>

                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Barbearias encontradas
                        </p>
                    </div>

                </div>

                <div class="flex items-center gap-4 rounded-xl border border-blue-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-[#101b2d]">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl text-blue-600 dark:bg-blue-950 dark:text-blue-300">
                        👥
                    </div>

                    <div>
                        <p class="text-2xl font-bold text-[#10264a] dark:text-white">
                            {{ $barbershops->sum(fn ($shop) => $shop->barberShifts->where('status', 'active')->count()) }}
                        </p>

                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Profissionais em expediente
                        </p>
                    </div>

                </div>

            </section>

            <!-- BARBEARIAS -->
            <section class="mt-8">

                <div class="mb-5">

                    <h2 class="text-xl font-bold text-[#10264a] dark:text-white">
                        Barbearias da sua região
                    </h2>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Escolha uma barbearia e encontre seu profissional.
                    </p>

                </div>

                @forelse ($barbershops as $barbershop)

                    <article class="mb-5 overflow-hidden rounded-xl border border-blue-100 bg-white shadow-sm dark:border-slate-800 dark:bg-[#101b2d]">

                        <!-- DADOS DA BARBEARIA -->
                        <div class="flex flex-col gap-5 p-5 md:flex-row md:p-6">

                            <div class="shrink-0">

                                @if ($barbershop->photo)

                                    <img
                                        src="{{ asset('storage/' . $barbershop->photo) }}"
                                        alt="{{ $barbershop->name }}"
                                        class="h-48 w-full rounded-lg object-cover md:w-64"
                                    >

                                @else

                                    <div class="flex h-48 w-full items-center justify-center rounded-lg bg-blue-50 text-sm text-slate-400 dark:bg-slate-800 dark:text-slate-500 md:w-64">
                                        Sem foto disponível
                                    </div>

                                @endif

                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-3">

                                    <h3 class="text-xl font-bold text-[#10264a] dark:text-white">
                                        {{ $barbershop->name }}
                                    </h3>

                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                        {{ $barbershop->proximity_label }}
                                    </span>

                                </div>

                                <!-- AVALIAÇÕES -->
                                <div class="mt-3 flex flex-wrap items-center gap-2">

                                    @if ($barbershop->reviews_count > 0)

                                        <span class="tracking-wider text-amber-500">
                                            @for ($star = 1; $star <= 5; $star++)
                                                {{ $star <= round($barbershop->average_rating) ? '★' : '☆' }}
                                            @endfor
                                        </span>

                                        <span class="font-bold text-[#10264a] dark:text-white">
                                            {{ number_format($barbershop->average_rating, 1, ',', '.') }}
                                        </span>

                                        <span class="text-sm text-slate-500 dark:text-slate-400">
                                            ({{ $barbershop->reviews_count }} {{ $barbershop->reviews_count === 1 ? 'avaliação' : 'avaliações' }})
                                        </span>

                                    @else

                                        <span class="text-sm text-slate-500 dark:text-slate-400">
                                            Ainda sem avaliações
                                        </span>

                                    @endif

                                </div>

                                <a
                                    href="{{ route('client.barbershop.reviews', $barbershop->id) }}"
                                    class="mt-3 inline-block text-sm font-semibold text-blue-600 transition hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                >
                                    ★ Ver avaliações e comentários →
                                </a>

                                <!-- LOCALIZAÇÃO -->
                                <div class="mt-4 space-y-1 text-sm text-slate-500 dark:text-slate-400">

                                    <p>
                                        {{ $barbershop->state }} →
                                        {{ $barbershop->city }} →
                                        {{ $barbershop->neighborhood }}
                                    </p>

                                    <p>{{ $barbershop->street }}</p>

                                </div>

                            </div>

                        </div>

                        <!-- PROFISSIONAIS -->
                        <div class="border-t border-blue-100 bg-[#f8faff] p-5 dark:border-slate-800 dark:bg-[#0c1626] md:p-6">

                            <h4 class="font-bold text-[#10264a] dark:text-white">
                                Profissionais da barbearia
                            </h4>

                            @forelse ($barbershop->barberShifts as $shift)

                                <div class="mt-4 rounded-xl border border-blue-100 bg-white p-4 dark:border-slate-700 dark:bg-[#142238]">

                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                        <!-- PERFIL DO BARBEIRO -->
                                        <div class="flex items-center gap-4">

                                            @if ($shift->barber->photo)

                                                <img
                                                    src="{{ asset('storage/' . $shift->barber->photo) }}"
                                                    alt="Foto de {{ $shift->barber->name }}"
                                                    class="h-14 w-14 rounded-full border-2 border-blue-100 object-cover dark:border-slate-600"
                                                >

                                            @else

                                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xl font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                                    {{ strtoupper(substr($shift->barber->first_name ?? $shift->barber->name, 0, 1)) }}
                                                </div>

                                            @endif

                                            <div>

                                                <p class="font-bold text-[#10264a] dark:text-white">
                                                    {{ $shift->barber->first_name }}
                                                    {{ $shift->barber->last_name }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                    Barbeiro
                                                </p>

                                                @if ($shift->status === 'active')

                                                    <p class="mt-2 text-xs font-semibold text-green-600 dark:text-green-400">
                                                        ● Expediente ativo
                                                    </p>

                                                @elseif ($shift->status === 'paused')

                                                    <p class="mt-2 text-xs font-semibold text-yellow-600 dark:text-yellow-400">
                                                        ● Em pausa
                                                    </p>

                                                @endif

                                            </div>

                                        </div>

                                        <!-- FILA E ACESSO -->
                                        <div class="flex flex-col gap-3 sm:items-end">

                                            <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                                {{ $shift->waiting_count }}
                                                {{ $shift->waiting_count === 1 ? 'pessoa aguardando' : 'pessoas aguardando' }}
                                            </span>

                                            @if ($shift->status === 'active')

                                                <a
                                                    href="{{ route('client.queue.services', $shift->id) }}"
                                                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-blue-700"
                                                >
                                                    Escolher barbeiro →
                                                </a>

                                            @else

                                                <span class="rounded-lg bg-slate-100 px-5 py-2.5 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                                    Indisponível
                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                    @if ($shift->status === 'paused')

                                        <p class="mt-4 border-t border-blue-50 pt-3 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                                            Motivo da pausa:
                                            {{ $shift->pause_reason ?: 'Pausa temporária' }}
                                        </p>

                                    @endif

                                </div>

                            @empty

                                <p class="mt-3 rounded-lg bg-white p-4 text-sm text-slate-500 dark:bg-[#142238] dark:text-slate-400">
                                    Nenhum barbeiro disponível neste momento.
                                </p>

                            @endforelse

                        </div>

                    </article>

                @empty

                    <div class="rounded-xl border border-dashed border-blue-200 bg-white p-10 text-center shadow-sm dark:border-slate-700 dark:bg-[#101b2d]">

                        <div class="text-4xl text-blue-300">
                            ✂
                        </div>

                        <h3 class="mt-3 text-lg font-bold text-[#10264a] dark:text-white">
                            Nenhuma barbearia encontrada
                        </h3>

                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                            Ainda não encontramos barbearias cadastradas no seu bairro.
                        </p>

                    </div>

                @endforelse

            </section>

            <!-- SAIR NO CELULAR -->
            <div class="mt-8 border-t border-blue-100 pt-5 dark:border-slate-800 lg:hidden">

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-[#071b35] px-5 py-3 font-semibold text-white transition hover:bg-blue-900"
                    >
                        Sair da conta
                    </button>
                </form>

            </div>

            <!-- RODAPÉ -->
            <footer class="mt-10 border-t border-blue-100 py-5 text-center text-xs text-slate-400 dark:border-slate-800">
                © {{ date('Y') }} BarberPro. Todos os direitos reservados.
            </footer>

        </div>

    </main>

</div>

<!-- ATUALIZAÇÃO AUTOMÁTICA -->
<script>
    setInterval(() => {
        if (document.hidden) return;

        const activeElement = document.activeElement;

        if (
            activeElement &&
            ['INPUT', 'TEXTAREA', 'SELECT'].includes(activeElement.tagName)
        ) {
            return;
        }

        if (document.querySelector('form:focus-within')) return;

        window.location.reload();
    }, 15000);
</script>

</body>
</html>
