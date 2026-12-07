<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1d">
    <title>Minha fila | BarberPro</title>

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

@php
    $barber = $queueEntry?->barberShift?->barber;
    $barbershop = $queueEntry?->barberShift?->barbershop;

    $barberName = trim(($barber?->first_name ?? '') . ' ' . ($barber?->last_name ?? ''));
    $barbershopName = $barbershop?->name ?? 'Barbearia indisponível';

    $statusLabels = [
        'waiting' => 'Aguardando atendimento',
        'in_service' => 'Seu atendimento está em andamento',
        'skipped' => 'Você foi passado na fila',
    ];

    $statusLabel = $statusLabels[$queueEntry?->status] ?? 'Status desconhecido';

    $statusColor = match ($queueEntry?->status) {
        'in_service' => 'border-green-200 bg-green-50 text-green-700 dark:border-green-900 dark:bg-green-950 dark:text-green-300',
        'skipped' => 'border-yellow-200 bg-yellow-50 text-yellow-700 dark:border-yellow-900 dark:bg-yellow-950 dark:text-yellow-300',
        default => 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-900 dark:bg-blue-950 dark:text-blue-300',
    };
@endphp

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

            <a
                href="{{ route('client.dashboard') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-blue-100 transition hover:bg-white/10"
            >
                <span class="text-lg">⌂</span>
                Início
            </a>

            <a
                href="{{ route('client.queue.my') }}"
                class="flex items-center gap-3 rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white"
            >
                <span class="text-lg">☷</span>
                Minha fila
            </a>

            <a
                href="{{ route('client.profile.edit') }}"
                class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm text-blue-100 transition hover:bg-white/10"
            >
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
    <main class="min-w-0 flex-1">

        <!-- CABEÇALHO -->
        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-blue-100 bg-white px-6 py-4 shadow-sm dark:border-slate-800 dark:bg-[#101b2d]">

            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    BarberPro
                </p>

                <p class="font-semibold text-[#10264a] dark:text-white">
                    Acompanhamento da fila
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

        <div class="mx-auto max-w-5xl p-5 sm:p-8">

            <!-- TÍTULO -->
            <div class="mb-8">

                <p class="text-sm font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                    Acompanhamento
                </p>

                <h1 class="mt-2 text-3xl font-bold text-[#10264a] dark:text-white">
                    Minha fila
                </h1>

                <p class="mt-2 text-slate-500 dark:text-slate-400">
                    Acompanhe sua posição e o andamento do atendimento.
                </p>

                @if ($queueEntry)
                    <p class="mt-4 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-green-500"></span>
                        Atualização automática ativada
                    </p>
                @endif

            </div>

            <!-- MENSAGENS -->
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-900 dark:bg-green-950 dark:text-green-300">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (!$queueEntry)

                <!-- CLIENTE FORA DA FILA -->
                <section class="rounded-xl border border-blue-100 bg-white p-8 text-center shadow-sm dark:border-slate-800 dark:bg-[#101b2d]">

                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-blue-50 text-3xl dark:bg-blue-950">
                        ✂️
                    </div>

                    <h2 class="mt-5 text-xl font-bold text-[#10264a] dark:text-white">
                        Você não está em uma fila
                    </h2>

                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Escolha uma barbearia e um barbeiro para entrar na fila.
                    </p>

                    <a
                        href="{{ route('client.dashboard') }}"
                        class="mt-6 inline-block rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700"
                    >
                        Encontrar barbeiro
                    </a>

                </section>

            @else

                <!-- SITUAÇÃO DA FILA -->
                <section class="overflow-hidden rounded-xl border border-blue-100 bg-white shadow-sm dark:border-slate-800 dark:bg-[#101b2d]">

                    <!-- POSIÇÃO -->
                    <div class="border-b border-blue-100 bg-gradient-to-br from-[#e7f0ff] to-white px-6 py-8 text-center dark:border-slate-800 dark:from-[#172b49] dark:to-[#101b2d]">

                        <p class="text-sm font-semibold tracking-wider text-slate-500 dark:text-slate-400">
                            SUA POSIÇÃO ATUAL
                        </p>

                        <div class="mx-auto mt-4 flex h-32 w-32 items-center justify-center rounded-full border-4 border-blue-500 bg-white shadow-lg shadow-blue-100 dark:border-blue-400 dark:bg-[#0c1626] dark:shadow-none">

                            <span class="text-6xl font-bold text-blue-600 dark:text-blue-400">
                                {{ $queueEntry->position }}
                            </span>

                        </div>

                        <div class="mt-5 inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold {{ $statusColor }}">
                            <span class="h-2 w-2 rounded-full bg-current"></span>
                            {{ $statusLabel }}
                        </div>

                        <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                            Sua posição pode mudar conforme os atendimentos avançam.
                        </p>

                    </div>

                    <div class="space-y-6 p-5 sm:p-7">

                        <!-- BARBEARIA -->
                        <div>

                            <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Local do atendimento
                            </p>

                            <div class="flex items-center gap-4 rounded-xl border border-blue-100 bg-[#f8faff] p-4 dark:border-slate-700 dark:bg-[#142238]">

                                @if ($barbershop?->photo)

                                    <img
                                        src="{{ asset('storage/' . $barbershop->photo) }}"
                                        alt="Foto da barbearia"
                                        class="h-16 w-16 rounded-xl object-cover"
                                    >

                                @else

                                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-2xl font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                        {{ strtoupper(substr($barbershopName, 0, 1)) }}
                                    </div>

                                @endif

                                <div class="min-w-0">

                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Barbearia
                                    </p>

                                    <h2 class="mt-1 truncate text-lg font-bold text-[#10264a] dark:text-white">
                                        {{ $barbershopName }}
                                    </h2>

                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        Local do seu atendimento
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- BARBEIRO -->
                        <div>

                            <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Profissional responsável
                            </p>

                            <div class="flex items-center gap-4 rounded-xl border border-blue-100 bg-[#f8faff] p-4 dark:border-slate-700 dark:bg-[#142238]">

                                @if ($barber?->photo)

                                    <img
                                        src="{{ asset('storage/' . $barber->photo) }}"
                                        alt="Foto do barbeiro"
                                        class="h-16 w-16 rounded-full border-2 border-blue-200 object-cover dark:border-slate-600"
                                    >

                                @else

                                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-blue-100 text-2xl font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                        {{ strtoupper(substr($barberName ?: 'B', 0, 1)) }}
                                    </div>

                                @endif

                                <div class="min-w-0">

                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Seu barbeiro
                                    </p>

                                    <h2 class="mt-1 truncate text-lg font-bold text-[#10264a] dark:text-white">
                                        {{ $barberName ?: 'Barbeiro indisponível' }}
                                    </h2>

                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        Profissional responsável pelo serviço
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- SERVIÇO -->
                        <div>

                            <p class="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Detalhes do serviço
                            </p>

                            <div class="grid gap-3 sm:grid-cols-2">

                                <div class="rounded-xl border border-blue-100 bg-[#f8faff] p-4 dark:border-slate-700 dark:bg-[#142238]">

                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Serviço escolhido
                                    </p>

                                    <p class="mt-2 font-semibold text-[#10264a] dark:text-white">
                                        {{ $queueEntry->service?->name ?? 'Serviço indisponível' }}
                                    </p>

                                </div>

                                <div class="rounded-xl border border-blue-100 bg-[#f8faff] p-4 dark:border-slate-700 dark:bg-[#142238]">

                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Valor
                                    </p>

                                    <p class="mt-2 text-xl font-bold text-blue-600 dark:text-blue-400">

                                        @if ($queueEntry->service)
                                            R$ {{ number_format((float) $queueEntry->service->price, 2, ',', '.') }}
                                        @else
                                            Não disponível
                                        @endif

                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- AVISO -->
                        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4 dark:border-blue-900 dark:bg-blue-950/50">

                            <div class="flex gap-3">

                                <span class="text-xl text-blue-600 dark:text-blue-400">
                                    ℹ
                                </span>

                                <div>

                                    <p class="font-semibold text-[#10264a] dark:text-white">
                                        Fique atento à sua vez
                                    </p>

                                    <p class="mt-1 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                                        Acompanhe sua posição e permaneça próximo da barbearia. Quando chegar sua vez, esteja disponível para o atendimento.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- CANCELAR FILA -->
                        @if (in_array($queueEntry->status, ['waiting', 'skipped']))

                            <form
                                method="POST"
                                action="{{ route('client.queue.cancel') }}"
                                onsubmit="return confirm('Tem certeza de que deseja sair da fila?');"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="w-full rounded-xl border border-red-200 bg-red-50 px-6 py-3 font-semibold text-red-600 transition hover:bg-red-100 dark:border-red-900 dark:bg-red-950 dark:text-red-300 dark:hover:bg-red-900"
                                >
                                    Sair da fila
                                </button>

                            </form>

                        @elseif ($queueEntry->status === 'in_service')

                            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-900 dark:bg-green-950 dark:text-green-300">
                                Seu atendimento já começou. Não é mais possível sair da fila por esta opção.
                            </div>

                        @endif

                    </div>

                </section>

            @endif

            <!-- AVALIAÇÃO PENDENTE -->
            @if ($pendingReview)

                <section class="mt-8 overflow-hidden rounded-xl border border-blue-100 bg-white shadow-sm dark:border-slate-800 dark:bg-[#101b2d]">

                    <div class="border-b border-blue-100 bg-blue-50 p-6 dark:border-slate-800 dark:bg-[#172b49]">

                        <p class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                            Atendimento finalizado
                        </p>

                        <h2 class="mt-2 text-2xl font-bold text-[#10264a] dark:text-white">
                            Como foi sua experiência?
                        </h2>

                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                            Sua avaliação ajuda outros clientes a conhecerem o profissional.
                        </p>

                    </div>

                    <div class="p-5 sm:p-6">

                        <!-- PROFISSIONAL AVALIADO -->
                        <div class="flex items-center gap-4 rounded-xl border border-blue-100 bg-[#f8faff] p-4 dark:border-slate-700 dark:bg-[#142238]">

                            @if ($pendingReview->barberShift?->barber?->photo)

                                <img
                                    src="{{ asset('storage/' . $pendingReview->barberShift->barber->photo) }}"
                                    alt="Foto do barbeiro"
                                    class="h-14 w-14 rounded-full object-cover"
                                >

                            @else

                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xl font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                    {{ strtoupper(substr($pendingReview->barberShift?->barber?->first_name ?? 'B', 0, 1)) }}
                                </div>

                            @endif

                            <div class="min-w-0">

                                <p class="font-semibold text-[#10264a] dark:text-white">
                                    {{ $pendingReview->barberShift?->barber?->first_name ?? 'Barbeiro' }}
                                    {{ $pendingReview->barberShift?->barber?->last_name ?? '' }}
                                </p>

                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                    {{ $pendingReview->service?->name ?? 'Serviço indisponível' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $pendingReview->barberShift?->barbershop?->name ?? 'Barbearia' }}
                                </p>

                            </div>

                        </div>

                        <!-- FORMULÁRIO DE AVALIAÇÃO -->
                        <form
                            method="POST"
                            action="{{ route('client.review.store', $pendingReview->id) }}"
                            class="mt-6"
                        >
                            @csrf

                            <label class="block font-semibold text-[#10264a] dark:text-white">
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
                                        class="cursor-pointer text-4xl text-slate-300 transition hover:text-yellow-400 peer-checked:text-yellow-400"
                                        title="{{ $star }} estrelas"
                                    >
                                        ★
                                    </label>

                                @endfor

                            </div>

                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                De 1 estrela (ruim) até 5 estrelas (excelente).
                            </p>

                            <label
                                for="comment"
                                class="mt-6 block font-semibold text-[#10264a] dark:text-white"
                            >
                                Comentário (opcional)
                            </label>

                            <textarea
                                id="comment"
                                name="comment"
                                rows="4"
                                maxlength="1000"
                                placeholder="Conte como foi sua experiência..."
                                class="mt-2 w-full rounded-xl border border-blue-100 bg-[#f8faff] p-4 text-[#10264a] outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-[#142238] dark:text-white dark:placeholder:text-slate-500 dark:focus:ring-blue-950"
                            ></textarea>

                            <button
                                type="submit"
                                class="mt-5 w-full rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700"
                            >
                                Enviar avaliação
                            </button>

                        </form>

                    </div>

                </section>

            @endif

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

        const comment = document.getElementById('comment');

        if (comment && comment.value.trim() !== '') return;

        const rating = document.querySelector('input[name="rating"]:checked');

        if (rating) return;

        const activeElement = document.activeElement;

        if (
            activeElement &&
            ['INPUT', 'TEXTAREA', 'SELECT'].includes(activeElement.tagName)
        ) {
            return;
        }

        window.location.reload();
    }, 10000);
</script>

</body>
</html>
