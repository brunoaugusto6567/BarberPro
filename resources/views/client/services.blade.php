<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#020617">
    <title>Serviços | BarberPro</title>

    <!-- Aplica o tema antes do carregamento visual da página -->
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

<body class="min-h-screen bg-slate-100 text-slate-900 transition-colors dark:bg-slate-950 dark:text-white">

    <!-- CABEÇALHO -->
    <header class="border-b border-slate-200 bg-white px-6 py-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-2xl font-black text-blue-700 dark:text-blue-400">
                    BarberPro
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Escolha seu serviço
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">

                <button type="button"
                        data-theme-toggle
                        class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 dark:border-blue-800 dark:bg-blue-950 dark:text-blue-300 dark:hover:bg-blue-900">
                    ☼ Alternar tema
                </button>

                <a href="{{ route('client.dashboard') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                    Voltar
                </a>

            </div>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">

        <a href="{{ route('client.dashboard') }}"
           class="text-sm font-semibold text-blue-700 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">
            ← Voltar às barbearias
        </a>

        <!-- INFORMAÇÕES DA BARBEARIA -->
        <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">

            @if ($barbershop->photo)
                <img
                    src="{{ asset('storage/' . $barbershop->photo) }}"
                    alt="{{ $barbershop->name }}"
                    class="h-48 w-full object-cover sm:h-56"
                >
            @endif

            <div class="p-6">

                <p class="text-xs font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400">
                    BARBEARIA
                </p>

                <h2 class="mt-2 text-3xl font-black text-slate-900 dark:text-white">
                    {{ $barbershop->name }}
                </h2>

                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    {{ $barbershop->neighborhood }},
                    {{ $barbershop->city }} - {{ $barbershop->state }}
                </p>

                @if ($barbershop->street)
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        {{ $barbershop->street }}
                    </p>
                @endif

            </div>
        </section>

        <!-- PROFISSIONAL ESCOLHIDO -->
        <section class="mt-6 rounded-2xl border border-blue-200 bg-white p-6 shadow-sm dark:border-blue-900 dark:bg-slate-900">

            <p class="text-xs font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400">
                PROFISSIONAL ESCOLHIDO
            </p>

            <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-center">

                @if ($barberShift->barber->photo)

                    <img
                        src="{{ asset('storage/' . $barberShift->barber->photo) }}"
                        alt="Foto de {{ $barberShift->barber->name }}"
                        class="h-24 w-24 rounded-full border-2 border-blue-500 object-cover"
                    >

                @else

                    <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-full border-2 border-blue-500 bg-blue-50 text-4xl font-black text-blue-600 dark:bg-slate-800 dark:text-blue-400">
                        {{ strtoupper(substr($barberShift->barber->first_name ?? $barberShift->barber->name, 0, 1)) }}
                    </div>

                @endif

                <div>

                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white">
                        {{ $barberShift->barber->first_name }}
                        {{ $barberShift->barber->last_name }}
                    </h3>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Barbeiro profissional
                    </p>

                    <span class="mt-3 inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700 dark:bg-green-500/10 dark:text-green-400">
                        ● Expediente ativo
                    </span>

                </div>

            </div>
        </section>

        <!-- MENSAGENS -->
        @if (session('error'))
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- SERVIÇOS -->
        <section class="mt-10">

            <div class="mb-6">

                <p class="text-xs font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400">
                    CARDÁPIO
                </p>

                <h3 class="mt-2 text-2xl font-black text-slate-900 dark:text-white">
                    Serviços disponíveis
                </h3>

                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    Escolha o serviço desejado para entrar na fila deste barbeiro.
                </p>

            </div>

            @forelse ($services as $service)

                <div class="mt-5 flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-blue-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-blue-800 sm:flex-row">

                    @if ($service->photo)

                        <img
                            src="{{ asset('storage/' . $service->photo) }}"
                            alt="{{ $service->name }}"
                            class="h-36 w-full rounded-xl object-cover sm:w-40"
                        >

                    @else

                        <div class="flex h-36 w-full items-center justify-center rounded-xl bg-blue-50 text-4xl text-blue-600 dark:bg-slate-800 dark:text-blue-400 sm:w-40">
                            ✂
                        </div>

                    @endif

                    <div class="flex flex-1 flex-col justify-between">

                        <div>

                            <h4 class="text-xl font-bold text-slate-900 dark:text-white">
                                {{ $service->name }}
                            </h4>

                            @if ($service->description)
                                <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                                    {{ $service->description }}
                                </p>
                            @endif

                            <p class="mt-4 text-xl font-black text-blue-700 dark:text-blue-400">
                                R$ {{ number_format((float) $service->price, 2, ',', '.') }}
                            </p>

                        </div>

                        <form
                            action="{{ route('client.queue.join', $barberShift->id) }}"
                            method="POST"
                            class="mt-5"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="service_id"
                                value="{{ $service->id }}"
                            >

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-blue-600 px-5 py-3 font-bold text-white transition hover:bg-blue-700 sm:w-auto"
                            >
                                Escolher este serviço →
                            </button>

                        </form>

                    </div>
                </div>

            @empty

                <div class="mt-5 rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center dark:border-slate-700 dark:bg-slate-900">

                    <h4 class="font-semibold text-slate-900 dark:text-white">
                        Nenhum serviço disponível
                    </h4>

                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Esta barbearia ainda não cadastrou serviços ativos.
                    </p>

                </div>

            @endforelse

        </section>

        <!-- RODAPÉ -->
        <footer class="mt-12 border-t border-slate-200 py-5 text-center text-xs text-slate-400 dark:border-slate-800 dark:text-slate-500">
            © {{ date('Y') }} BarberPro. Todos os direitos reservados.
        </footer>

    </main>

</body>
</html>
