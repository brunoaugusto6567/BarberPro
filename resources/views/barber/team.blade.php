<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha equipe | BarberPro</title>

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
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-5">

        <a href="{{ route('barber.dashboard') }}"
           class="text-2xl font-black tracking-tight text-[#10264a] dark:text-white">
            Barber<span class="text-blue-600">Pro</span>
        </a>

        <div class="flex flex-wrap items-center gap-3">
            <button type="button"
                    data-theme-toggle
                    class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800 hover:bg-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300">
                Alternar tema
            </button>

            <a href="{{ route('barber.dashboard') }}"
               class="rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50 dark:border-slate-700 dark:text-blue-300 dark:hover:bg-slate-800">
                ← Voltar ao painel
            </a>
        </div>
    </div>
</header>

<main class="mx-auto max-w-6xl px-6 py-10">

    <div class="mb-8">
        <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
            Administração da barbearia
        </p>

        <h1 class="mt-2 text-3xl font-black">
            Minha equipe
        </h1>

        <p class="mt-2 text-slate-500 dark:text-slate-400">
            Gerencie os barbeiros que fazem parte da sua equipe.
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

    @if (!$barbershop)
        <section class="rounded-2xl border border-dashed border-blue-200 bg-white p-10 text-center dark:border-slate-700 dark:bg-[#101b2e]">
            <div class="text-4xl">🏪</div>

            <h2 class="mt-4 text-xl font-bold">
                Barbearia não encontrada
            </h2>

            <p class="mt-2 text-slate-500 dark:text-slate-400">
                Você precisa estar vinculado a uma barbearia para visualizar a equipe.
            </p>

            <a href="{{ route('barber.dashboard') }}"
               class="mt-6 inline-block rounded-xl bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">
                Voltar ao painel
            </a>
        </section>
    @else

        {{-- Informações da barbearia --}}
        <section class="mb-8 rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Barbearia
                    </p>

                    <h2 class="mt-1 text-xl font-bold">
                        {{ $barbershop->name }}
                    </h2>
                </div>

                <div class="rounded-xl bg-blue-50 px-4 py-3 text-sm font-bold text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">
                    {{ $members->count() }} {{ $members->count() === 1 ? 'barbeiro' : 'barbeiros' }}
                </div>
            </div>
        </section>

        @if ($isOwner)

            {{-- Convidar barbeiro --}}
            <section class="mb-8 rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

                <div class="mb-5">
                    <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                        Novo integrante
                    </p>

                    <h2 class="mt-1 text-xl font-bold">
                        Convidar barbeiro
                    </h2>

                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Informe o e-mail de um barbeiro que já possui cadastro no BarberPro.
                    </p>
                </div>

                <form method="POST" action="{{ route('barber.team.invite') }}"
                      class="flex flex-col gap-4 sm:flex-row">
                    @csrf

                    <div class="flex-1">
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Digite o e-mail do barbeiro"
                            required
                            class="w-full rounded-xl border border-blue-100 bg-[#f7faff] px-4 py-3 text-[#10264a] outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-950"
                        >

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="rounded-xl bg-blue-700 px-6 py-3 font-bold text-white transition hover:bg-blue-800">
                        Enviar convite
                    </button>
                </form>
            </section>

            {{-- Convites pendentes --}}
            <section class="mb-8">
                <div class="mb-5">
                    <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                        Aguardando resposta
                    </p>

                    <h2 class="mt-1 text-xl font-bold">
                        Convites pendentes
                    </h2>
                </div>

                <div class="space-y-3">
                    @forelse ($pendingInvitations as $invitation)
                        <article class="flex flex-col justify-between gap-3 rounded-2xl border border-blue-100 bg-white p-5 shadow-sm sm:flex-row sm:items-center dark:border-slate-800 dark:bg-[#101b2e]">
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl dark:bg-slate-800">
                                    ✉️
                                </div>

                                <div>
                                    <h3 class="font-bold">
                                        {{ $invitation->user->first_name ?? $invitation->user->name ?? 'Barbeiro' }}
                                        {{ $invitation->user->last_name ?? '' }}
                                    </h3>

                                    <p class="text-sm text-slate-500 dark:text-slate-400">
                                        {{ $invitation->user->email ?? 'E-mail indisponível' }}
                                    </p>
                                </div>
                            </div>

                            <span class="inline-flex w-fit rounded-full bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 dark:bg-blue-950/40 dark:text-blue-300">
                                Aguardando resposta
                            </span>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-blue-200 bg-white p-7 text-center dark:border-slate-700 dark:bg-[#101b2e]">
                            <p class="font-semibold">
                                Nenhum convite pendente.
                            </p>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Os convites enviados aparecerão aqui.
                            </p>
                        </div>
                    @endforelse
                </div>
            </section>

        @endif

        {{-- Integrantes da equipe --}}
        <section>
            <div class="mb-5">
                <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                    Equipe atual
                </p>

                <h2 class="mt-1 text-xl font-bold">
                    Barbeiros vinculados
                </h2>
            </div>

            <div class="space-y-3">
                @forelse ($members as $member)
                    <article class="flex items-center justify-between gap-4 rounded-2xl border border-blue-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

                        <div class="flex min-w-0 items-center gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-blue-50 font-bold text-blue-700 dark:bg-slate-800 dark:text-blue-300">
                                @if ($member->user?->photo)
                                    <img
                                        src="{{ asset('storage/' . $member->user->photo) }}"
                                        alt="Foto do barbeiro"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    {{ strtoupper(substr($member->user?->first_name ?? $member->user?->name ?? 'B', 0, 1)) }}
                                @endif
                            </div>

                            <div class="min-w-0">
                                <h3 class="truncate font-bold">
                                    {{ $member->user?->first_name ?? $member->user?->name ?? 'Barbeiro' }}
                                    {{ $member->user?->last_name ?? '' }}
                                </h3>

                                <p class="truncate text-sm text-slate-500 dark:text-slate-400">
                                    {{ $member->user?->email ?? 'E-mail indisponível' }}
                                </p>
                            </div>
                        </div>

                        <span class="shrink-0 rounded-full bg-green-50 px-3 py-2 text-xs font-bold text-green-700 dark:bg-green-950/40 dark:text-green-400">
                            Integrante
                        </span>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-blue-200 bg-white p-8 text-center dark:border-slate-700 dark:bg-[#101b2e]">
                        <div class="text-3xl">👥</div>

                        <p class="mt-3 font-semibold">
                            Ainda não há outros barbeiros na equipe.
                        </p>

                        @if ($isOwner)
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Convide um barbeiro para começar a montar sua equipe.
                            </p>
                        @endif
                    </div>
                @endforelse
            </div>
        </section>

    @endif

</main>

</body>
</html>
