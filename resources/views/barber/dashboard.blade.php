<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberPro | Painel do Barbeiro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-white">

    <header class="border-b border-zinc-800 px-6 py-5">
        <div class="mx-auto flex max-w-6xl items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-amber-500">BarberPro</h1>
                <p class="text-sm text-zinc-400">Painel do Barbeiro</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="rounded-lg border border-zinc-700 px-4 py-2 text-sm hover:bg-zinc-800">
                    Sair
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-800 bg-green-950 p-4 text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-10">
            <p class="text-sm text-amber-500">ÁREA DO BARBEIRO</p>
            <h2 class="mt-2 text-3xl font-bold">
                Olá, {{ auth()->user()->first_name }}!
            </h2>
            <p class="mt-2 text-zinc-400">
                Gerencie sua barbearia e acompanhe seus atendimentos.
            </p>
        </div>

        @if ($barbershop)

            <section class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
                <div class="flex flex-col justify-between gap-4 sm:flex-row">
                    <div class="space-y-3">
                    @if ($barbershop->photo)
                        <img
                            src="{{ asset('storage/' . $barbershop->photo) }}"
                            alt="Foto da {{ $barbershop->name }}"
                            class="h-32 w-full rounded-xl object-cover sm:h-40 sm:w-56"
                        >
                    @else
                        <div class="flex h-32 w-full items-center justify-center rounded-xl border border-dashed border-zinc-700 bg-zinc-800 text-sm text-zinc-400 sm:h-40 sm:w-56">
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
                            class="block w-full text-sm text-zinc-400 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:font-semibold file:text-zinc-950 hover:file:bg-amber-400"
                        >

                        <button
                            type="submit"
                            class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400"
                        >
                            Alterar foto
                        </button>
                    </form>
                </div>
                    <div>
                        <p class="text-sm text-zinc-400">MINHA BARBEARIA</p>
                        <h3 class="mt-2 text-2xl font-bold">
                            {{ $barbershop->name }}
                        </h3>
                        <p class="mt-2 text-sm text-zinc-400">
                            Código: {{ $barbershop->code }}
                        </p>
                    </div>

                    <span class="h-fit rounded-full bg-green-950 px-4 py-2 text-sm text-green-400">
                        Cadastrada
                    </span>
                </div>

                <div class="mt-6 grid gap-5 border-t border-zinc-800 pt-6 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-zinc-500">Localização</p>
                        <p class="mt-1">
                            {{ $barbershop->neighborhood }},
                            {{ $barbershop->city }} - {{ $barbershop->state }}
                        </p>
                        <p class="mt-1 text-sm text-zinc-400">
                            {{ $barbershop->street }}
                        </p>

                        @if ($barbershop->reference_point)
                            <p class="mt-1 text-sm text-zinc-400">
                                Referência: {{ $barbershop->reference_point }}
                            </p>
                        @endif
                    </div>

                    <div>
                        <p class="text-sm text-zinc-500">Funcionamento</p>
                        <p class="mt-1">
                            {{ \Carbon\Carbon::parse($barbershop->opening_time)->format('h:i A') }}
                            até
                            {{ \Carbon\Carbon::parse($barbershop->closing_time)->format('h:i A') }}
                        </p>
                    </div>
                </div>
            </section>

        @else

            <section class="rounded-2xl border border-dashed border-zinc-700 bg-zinc-900 p-8 text-center">
                <h3 class="text-xl font-semibold">Cadastre sua barbearia</h3>
                <p class="mt-2 text-zinc-400">
                    Para começar a gerenciar sua equipe e receber clientes,
                    primeiro cadastre sua barbearia.
                </p>

                <a href="{{ route('barber.barbershop.create') }}"
                    class="mt-6 inline-block rounded-lg bg-amber-500 px-6 py-3 font-semibold text-black hover:bg-amber-400">
                    + Cadastrar minha barbearia
                </a>
            </section>

        
        @endif

        @if ($barbershop)
            <section class="mt-8 rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
                <p class="text-sm text-amber-500">CONTROLE DE EXPEDIENTE</p>
                <h3 class="mt-2 text-xl font-bold">Meu expediente</h3>

                @if (session('error'))
                    <div class="mt-4 rounded-lg border border-red-800 bg-red-950 p-3 text-red-300">
                        {{ session('error') }}
                    </div>
                @endif

                @if (!$barberShift)
                    <p class="mt-2 text-sm text-zinc-400">
                        Você ainda não iniciou seu expediente.
                    </p>

                    <form action="{{ route('barber.shift.start') }}" method="POST" class="mt-5">
                        @csrf
                        <button type="submit"
                            class="rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-500">
                            Iniciar expediente
                        </button>
                    </form>

                @elseif ($barberShift->status === 'active')
                    <p class="mt-2 text-sm text-green-400">
                        Expediente ativo. Você está disponível para receber clientes.
                    </p>

                    <form action="{{ route('barber.shift.pause') }}" method="POST" class="mt-5 space-y-3">
                        @csrf
                        <label for="pause_reason" class="block text-sm text-zinc-300">
                            Motivo da pausa
                        </label>

                        <input
                            type="text"
                            name="pause_reason"
                            id="pause_reason"
                            maxlength="255"
                            required
                            placeholder="Ex.: Fui almoçar"
                            class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-white placeholder-zinc-500"
                        >

                        <button type="submit"
                            class="rounded-lg bg-amber-500 px-5 py-3 font-semibold text-zinc-950 hover:bg-amber-400">
                            Pausar expediente
                        </button>
                    </form>

                    <form action="{{ route('barber.shift.finish') }}" method="POST" class="mt-3"
                        onsubmit="return confirm('Tem certeza de que deseja encerrar seu expediente?')">
                        @csrf
                        <button type="submit"
                            class="rounded-lg border border-red-800 px-5 py-3 font-semibold text-red-400 hover:bg-red-950">
                            Encerrar expediente
                        </button>
                    </form>

                @elseif ($barberShift->status === 'paused')
                    <p class="mt-2 text-sm text-amber-400">
                        Expediente pausado.
                    </p>

                    <p class="mt-1 text-sm text-zinc-400">
                        Motivo: {{ $barberShift->pause_reason }}
                    </p>

                    <form action="{{ route('barber.shift.resume') }}" method="POST" class="mt-5">
                        @csrf
                        <button type="submit"
                            class="rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-500">
                            Retomar expediente
                        </button>
                    </form>

                    <form action="{{ route('barber.shift.finish') }}" method="POST" class="mt-3"
                        onsubmit="return confirm('Tem certeza de que deseja encerrar seu expediente?')">
                        @csrf
                        <button type="submit"
                            class="rounded-lg border border-red-800 px-5 py-3 font-semibold text-red-400 hover:bg-red-950">
                            Encerrar expediente
                        </button>
                    </form>
                @endif
            </section>
        @endif

        <section class="mt-10 grid gap-5 md:grid-cols-3">


            <a href="{{ route('barber.team.index') }}"
                class="block rounded-xl border border-zinc-800 bg-zinc-900 p-6 transition hover:border-amber-500 hover:bg-zinc-800">

                <h3 class="text-lg font-semibold text-amber-500">
                    Minha equipe
                </h3>

                <p class="mt-2 text-sm text-zinc-400">
                    Gerencie os barbeiros que trabalham na sua barbearia.
                </p>

                <p class="mt-4 text-sm font-semibold text-amber-500">
                    Gerenciar equipe →
                </p>
            </a>

            <a href="{{ route('barber.queue.index') }}"
                class="block rounded-xl border border-zinc-800 bg-zinc-900 p-4 transition hover:border-amber-500">

                    <h3 class="font-bold text-white">
                        Minha fila
                    </h3>

                    <p class="mt-2 text-sm text-zinc-400">
                        Acompanhe os clientes aguardando atendimento.
                    </p>

                    <span class="mt-4 inline-block text-sm font-semibold text-amber-500">
                        Gerenciar fila →
                    </span>
            </a>

            <a href="{{ route('barber.services.index') }}"
                class="block rounded-xl border border-zinc-800 bg-zinc-900 p-6 transition hover:border-amber-500 hover:bg-zinc-800">

                    <h3 class="text-lg font-semibold text-amber-500">
                        Meus serviços
                    </h3>

                    <p class="mt-2 text-sm text-zinc-400">
                        Cadastre cortes e serviços oferecidos.
                    </p>

                    <p class="mt-4 text-sm font-semibold text-amber-500">
                        Gerenciar serviços →
                    </p>
                </a>

        </section>

    </main>

</body>
</html>
