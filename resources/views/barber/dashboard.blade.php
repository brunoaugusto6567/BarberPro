<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberPro | Painel do Barbeiro</title>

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

    {{-- Cabeçalho --}}
    <header class="border-b border-blue-100 bg-white dark:border-slate-800 dark:bg-[#101b2e]">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 sm:py-5">

            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-black text-white">
                    B
                </div>

                <div>
                    <h1 class="text-xl font-black tracking-tight text-[#10264a] sm:text-2xl dark:text-white">
                        Barber<span class="text-blue-600 dark:text-blue-400">Pro</span>
                    </h1>

                    <p class="text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                        Painel do Barbeiro
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                    data-theme-toggle
                    class="rounded-xl border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-800 transition hover:bg-blue-100 sm:px-4 sm:text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300 dark:hover:bg-slate-700">
                    Alternar tema
                </button>

                <a href="{{ route('barber.profile.edit') }}"
                    class="rounded-xl border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50 sm:px-4 sm:text-sm dark:border-slate-700 dark:text-blue-300 dark:hover:bg-slate-800">
                    Meu perfil
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="rounded-xl bg-[#10264a] px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-800 sm:text-sm dark:bg-blue-600 dark:hover:bg-blue-500">
                        Sair
                    </button>
                </form>
            </div>

        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-10">

        {{-- Mensagens --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700 sm:text-base dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        {{-- Apresentação --}}
        <div class="mb-7 sm:mb-10">
            <p class="text-xs font-bold tracking-wider text-blue-600 sm:text-sm dark:text-blue-400">
                ÁREA DO BARBEIRO
            </p>

            <h2 class="mt-2 text-2xl font-black sm:text-3xl">
                Olá, {{ auth()->user()->first_name }}!
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-400">
                Gerencie sua barbearia e acompanhe seus atendimentos.
            </p>
        </div>

        {{-- Dados da barbearia --}}
        @if ($barbershop)

            <section class="rounded-2xl border border-blue-100 bg-white p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-[#101b2e]">

                <div class="flex flex-col gap-5 sm:flex-row sm:items-start">

                    <div class="w-full space-y-3 sm:w-56 sm:shrink-0">
                        @if ($barbershop->photo)
                            <img
                                src="{{ asset('storage/' . $barbershop->photo) }}"
                                alt="Foto da {{ $barbershop->name }}"
                                class="h-44 w-full rounded-xl object-cover sm:h-40"
                            >
                        @else
                            <div class="flex h-44 w-full items-center justify-center rounded-xl border border-dashed border-blue-200 bg-blue-50 text-sm text-slate-500 sm:h-40 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400">
                                Nenhuma foto cadastrada
                            </div>
                        @endif

                        <form
                            action="{{ route('barber.barbershop.photo') }}"
                            method="POST"
                            enctype="multipart/form-data"
                            class="space-y-3"
                        >
                            @csrf

                            <input
                                type="file"
                                name="photo"
                                accept="image/*"
                                required
                                class="block w-full text-xs text-slate-500 file:mr-2 file:rounded-lg file:border-0 file:bg-blue-700 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-800 sm:text-sm dark:text-slate-400"
                            >

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800"
                            >
                                Alterar foto
                            </button>
                        </form>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold tracking-wider text-blue-600 sm:text-sm dark:text-blue-400">
                            MINHA BARBEARIA
                        </p>

                        <h3 class="mt-2 break-words text-xl font-bold sm:text-2xl">
                            {{ $barbershop->name }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                            Código: {{ $barbershop->code }}
                        </p>
                    </div>

                    <span class="w-fit shrink-0 rounded-full bg-green-100 px-4 py-2 text-xs font-semibold text-green-700 sm:text-sm dark:bg-green-950 dark:text-green-400">
                        Cadastrada
                    </span>

                </div>

                <div class="mt-6 grid gap-5 border-t border-blue-100 pt-6 sm:grid-cols-2 dark:border-slate-800">

                    <div>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Localização
                        </p>

                        <p class="mt-1 text-sm font-semibold leading-relaxed sm:text-base">
                            {{ $barbershop->neighborhood }},
                            {{ $barbershop->city }} - {{ $barbershop->state }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ $barbershop->street }}
                        </p>

                        @if ($barbershop->reference_point)
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Referência: {{ $barbershop->reference_point }}
                            </p>
                        @endif
                    </div>

                    <div>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Funcionamento
                        </p>

                        <p class="mt-1 text-sm font-semibold sm:text-base">
                            {{ \Carbon\Carbon::parse($barbershop->opening_time)->format('h:i A') }}
                            até
                            {{ \Carbon\Carbon::parse($barbershop->closing_time)->format('h:i A') }}
                        </p>
                    </div>

                </div>
            </section>

        @else

            <section class="rounded-2xl border border-dashed border-blue-200 bg-white p-6 text-center shadow-sm sm:p-8 dark:border-slate-700 dark:bg-[#101b2e]">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-3xl dark:bg-slate-800">
                    ✂
                </div>

                <h3 class="mt-4 text-xl font-bold">
                    Cadastre sua barbearia
                </h3>

                <p class="mx-auto mt-2 max-w-lg text-sm leading-relaxed text-slate-500 sm:text-base dark:text-slate-400">
                    Para começar a gerenciar sua equipe e receber clientes,
                    primeiro cadastre sua barbearia.
                </p>

                <a href="{{ route('barber.barbershop.create') }}"
                    class="mt-6 inline-block rounded-xl bg-blue-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 sm:text-base">
                    + Cadastrar minha barbearia
                </a>

            </section>

        @endif

        {{-- Avaliações do barbeiro --}}
        <section class="mt-6 rounded-2xl border border-blue-100 bg-white p-4 shadow-sm sm:mt-8 sm:p-6 dark:border-slate-800 dark:bg-[#101b2e]">

            <div>
                <p class="text-xs font-bold tracking-wider text-blue-600 sm:text-sm dark:text-blue-400">
                    REPUTAÇÃO
                </p>

                <h3 class="mt-2 text-xl font-bold sm:text-2xl">
                    Minhas avaliações
                </h3>

                <p class="mt-1 text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                    Acompanhe as opiniões dos clientes sobre seus atendimentos.
                </p>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3 sm:mt-6 sm:gap-4">

                <div class="rounded-xl border border-blue-100 bg-blue-50/70 p-4 sm:p-5 dark:border-slate-700 dark:bg-slate-900/60">
                    <p class="text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                        Média das avaliações
                    </p>

                    <div class="mt-2 flex flex-wrap items-center gap-2 sm:gap-3">
                        <span class="text-3xl font-black sm:text-4xl">
                            {{ $averageRating ? number_format($averageRating, 1, ',', '.') : '—' }}
                        </span>

                        <div>
                            <div class="text-sm text-blue-600 sm:text-xl dark:text-blue-400">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $averageRating && $i <= round($averageRating) ? '★' : '☆' }}
                                @endfor
                            </div>

                            <p class="text-[10px] text-slate-500 sm:text-xs dark:text-slate-400">
                                De 5 estrelas
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-blue-100 bg-blue-50/70 p-4 sm:p-5 dark:border-slate-700 dark:bg-slate-900/60">
                    <p class="text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                        Total de avaliações
                    </p>

                    <p class="mt-2 text-3xl font-black sm:text-4xl">
                        {{ $reviewsCount }}
                    </p>

                    <p class="mt-1 text-[10px] text-slate-500 sm:text-xs dark:text-slate-400">
                        Avaliações recebidas
                    </p>
                </div>

            </div>

            <div class="mt-6 sm:mt-7">
                <h4 class="font-semibold">
                    Comentários recentes
                </h4>

                @forelse ($recentReviews as $review)

                    <div class="mt-3 rounded-xl border border-blue-100 bg-white p-4 sm:mt-4 sm:p-5 dark:border-slate-700 dark:bg-slate-900/60">

                        <div class="flex flex-col justify-between gap-2 sm:flex-row">
                            <div>
                                <p class="text-sm font-semibold sm:text-base">
                                    {{ $review->client->first_name ?? 'Cliente' }}
                                    {{ $review->client->last_name ?? '' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500 sm:text-sm dark:text-slate-400">
                                    {{ $review->queueEntry->service->name ?? 'Atendimento' }}
                                </p>
                            </div>

                            <div class="text-lg text-blue-600 dark:text-blue-400">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= $review->rating ? '★' : '☆' }}
                                @endfor
                            </div>
                        </div>

                        @if ($review->comment)
                            <p class="mt-3 text-sm leading-relaxed text-slate-700 sm:mt-4 dark:text-slate-300">
                                {{ $review->comment }}
                            </p>
                        @else
                            <p class="mt-3 text-sm italic text-slate-500 dark:text-slate-400">
                                O cliente não deixou um comentário.
                            </p>
                        @endif

                        <p class="mt-3 text-xs text-slate-400 dark:text-slate-500">
                            {{ $review->created_at->format('d/m/Y') }}
                        </p>

                    </div>

                @empty

                    <div class="mt-4 rounded-xl border border-dashed border-blue-200 p-5 text-center sm:p-6 dark:border-slate-700">
                        <p class="text-sm text-slate-500 sm:text-base dark:text-slate-400">
                            Você ainda não recebeu avaliações.
                        </p>

                        <p class="mt-1 text-xs text-slate-400 sm:text-sm dark:text-slate-500">
                            Quando os clientes avaliarem seus atendimentos, elas aparecerão aqui.
                        </p>
                    </div>

                @endforelse
            </div>

        </section>

        {{-- Controle de expediente --}}
        @if ($barbershop)

            <section class="mt-6 rounded-2xl border border-blue-100 bg-white p-4 shadow-sm sm:mt-8 sm:p-6 dark:border-slate-800 dark:bg-[#101b2e]">

                <p class="text-xs font-bold tracking-wider text-blue-600 sm:text-sm dark:text-blue-400">
                    CONTROLE DE EXPEDIENTE
                </p>

                <h3 class="mt-2 text-xl font-bold">
                    Meu expediente
                </h3>

                @if (session('error'))
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                        {{ session('error') }}
                    </div>
                @endif

                @if (!$barberShift)

                    <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                        Você ainda não iniciou seu expediente.
                    </p>

                    <form action="{{ route('barber.shift.start') }}" method="POST" class="mt-5">
                        @csrf

                        <button type="submit"
                            class="w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 sm:w-auto sm:text-base">
                            Iniciar expediente
                        </button>
                    </form>

                @elseif ($barberShift->status === 'active')

                    <p class="mt-2 text-sm font-medium text-green-600 dark:text-green-400">
                        Expediente ativo. Você está disponível para receber clientes.
                    </p>

                    <form action="{{ route('barber.shift.pause') }}" method="POST" class="mt-5 space-y-3">
                        @csrf

                        <label for="pause_reason" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Motivo da pausa
                        </label>

                        <input
                            type="text"
                            name="pause_reason"
                            id="pause_reason"
                            maxlength="255"
                            required
                            placeholder="Ex.: Fui almoçar"
                            class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-sm text-[#10264a] placeholder-slate-400 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900"
                        >

                        <button type="submit"
                            class="w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 sm:w-auto sm:text-base">
                            Pausar expediente
                        </button>
                    </form>

                    <form action="{{ route('barber.shift.finish') }}" method="POST" class="mt-3"
                        onsubmit="return confirm('Tem certeza de que deseja encerrar seu expediente?')">
                        @csrf

                        <button type="submit"
                            class="w-full rounded-xl border border-red-200 px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50 sm:w-auto sm:text-base dark:border-red-900 dark:text-red-400 dark:hover:bg-red-950/40">
                            Encerrar expediente
                        </button>
                    </form>

                @elseif ($barberShift->status === 'paused')

                    <p class="mt-2 text-sm font-medium text-blue-600 dark:text-blue-400">
                        Expediente pausado.
                    </p>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Motivo: {{ $barberShift->pause_reason }}
                    </p>

                    <form action="{{ route('barber.shift.resume') }}" method="POST" class="mt-5">
                        @csrf

                        <button type="submit"
                            class="w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 sm:w-auto sm:text-base">
                            Retomar expediente
                        </button>
                    </form>

                    <form action="{{ route('barber.shift.finish') }}" method="POST" class="mt-3"
                        onsubmit="return confirm('Tem certeza de que deseja encerrar seu expediente?')">
                        @csrf

                        <button type="submit"
                            class="w-full rounded-xl border border-red-200 px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50 sm:w-auto sm:text-base dark:border-red-900 dark:text-red-400 dark:hover:bg-red-950/40">
                            Encerrar expediente
                        </button>
                    </form>

                @endif

            </section>

        @endif

        {{-- Atalhos do painel --}}
        <section class="mt-7 grid grid-cols-2 gap-3 sm:mt-10 sm:gap-5 lg:grid-cols-4">

            <a href="{{ route('barber.team.index') }}"
                class="group flex min-w-0 flex-col rounded-2xl border border-blue-100 bg-white p-3 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-md sm:p-5 lg:p-6 dark:border-slate-800 dark:bg-[#101b2e] dark:hover:border-blue-700">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-xl sm:h-12 sm:w-12 sm:text-2xl dark:bg-slate-800">
                    👥
                </div>

                <h3 class="mt-3 text-sm font-bold leading-tight text-blue-700 sm:mt-4 sm:text-lg dark:text-blue-400">
                    Minha equipe
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-500 sm:text-sm dark:text-slate-400">
                    Gerencie os barbeiros que trabalham na sua barbearia.
                </p>

                <p class="mt-auto pt-3 text-xs font-semibold text-blue-700 sm:text-sm dark:text-blue-400">
                    Gerenciar equipe →
                </p>
            </a>

            <a href="{{ route('barber.invitations') }}"
                class="group flex min-w-0 flex-col rounded-2xl border border-blue-100 bg-white p-3 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-md sm:p-5 lg:p-6 dark:border-slate-800 dark:bg-[#101b2e] dark:hover:border-blue-700">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-xl sm:h-12 sm:w-12 sm:text-2xl dark:bg-slate-800">
                    ✉️
                </div>

                <h3 class="mt-3 text-sm font-bold leading-tight text-blue-700 sm:mt-4 sm:text-lg dark:text-blue-400">
                    Convites recebidos
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-500 sm:text-sm dark:text-slate-400">
                    Veja os convites de outras barbearias e aceite ou recuse.
                </p>

                <p class="mt-auto pt-3 text-xs font-semibold text-blue-700 sm:text-sm dark:text-blue-400">
                    Ver convites →
                </p>
            </a>

            <a href="{{ route('barber.queue.index') }}"
                class="group flex min-w-0 flex-col rounded-2xl border border-blue-100 bg-white p-3 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-md sm:p-5 lg:p-6 dark:border-slate-800 dark:bg-[#101b2e] dark:hover:border-blue-700">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-xl sm:h-12 sm:w-12 sm:text-2xl dark:bg-slate-800">
                    📋
                </div>

                <h3 class="mt-3 text-sm font-bold leading-tight text-blue-700 sm:mt-4 sm:text-lg dark:text-blue-400">
                    Minha fila
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-500 sm:text-sm dark:text-slate-400">
                    Acompanhe os clientes aguardando atendimento.
                </p>

                <p class="mt-auto pt-3 text-xs font-semibold text-blue-700 sm:text-sm dark:text-blue-400">
                    Gerenciar fila →
                </p>
            </a>

            <a href="{{ route('barber.services.index') }}"
                class="group flex min-w-0 flex-col rounded-2xl border border-blue-100 bg-white p-3 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-md sm:p-5 lg:p-6 dark:border-slate-800 dark:bg-[#101b2e] dark:hover:border-blue-700">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-xl sm:h-12 sm:w-12 sm:text-2xl dark:bg-slate-800">
                    ✂️
                </div>

                <h3 class="mt-3 text-sm font-bold leading-tight text-blue-700 sm:mt-4 sm:text-lg dark:text-blue-400">
                    Meus serviços
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-500 sm:text-sm dark:text-slate-400">
                    Cadastre cortes e serviços oferecidos.
                </p>

                <p class="mt-auto pt-3 text-xs font-semibold text-blue-700 sm:text-sm dark:text-blue-400">
                    Gerenciar serviços →
                </p>
            </a>

        </section>

    </main>

</body>
</html>
