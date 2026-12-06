<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços | BarberPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-white">

    <header class="border-b border-zinc-800 px-8 py-5">
        <h1 class="text-2xl font-bold text-amber-500">BarberPro</h1>
        <p class="text-sm text-zinc-400">Escolha seu serviço</p>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-10">

        <a href="{{ route('client.dashboard') }}"
            class="text-sm text-amber-500 hover:text-amber-400">
            ← Voltar às barbearias
        </a>

        <div class="mt-6">
            <h2 class="text-3xl font-bold">{{ $barbershop->name }}</h2>

            <p class="mt-2 text-zinc-400">
                Barbeiro:
                {{ $barberShift->barber->first_name }}
                {{ $barberShift->barber->last_name }}
            </p>
        </div>

        @if (session('error'))
            <div class="mt-6 rounded-lg border border-red-800 bg-red-950 p-4 text-red-300">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-red-800 bg-red-950 p-4 text-red-300">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="mt-10">
            <h3 class="text-xl font-bold text-amber-500">
                Serviços disponíveis
            </h3>

            @forelse ($services as $service)
                <div class="mt-5 flex flex-col gap-5 rounded-xl border border-zinc-800 bg-zinc-900 p-5 sm:flex-row">

                    @if ($service->photo)
                        <img
                            src="{{ asset('storage/' . $service->photo) }}"
                            alt="{{ $service->name }}"
                            class="h-36 w-full rounded-lg object-cover sm:w-40"
                        >
                    @endif

                    <div class="flex-1">
                        <h4 class="text-lg font-bold">
                            {{ $service->name }}
                        </h4>

                        @if ($service->description)
                            <p class="mt-2 text-sm text-zinc-400">
                                {{ $service->description }}
                            </p>
                        @endif

                        <p class="mt-3 text-lg font-semibold text-green-400">
                            R$ {{ number_format((float) $service->price, 2, ',', '.') }}
                        </p>

                        <form
                            action="{{ route('client.queue.join', $barberShift->id) }}"
                            method="POST"
                            class="mt-4"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="service_id"
                                value="{{ $service->id }}"
                            >

                            <button
                                type="submit"
                                class="rounded-lg bg-amber-500 px-5 py-3 font-semibold text-zinc-950 transition hover:bg-amber-400"
                            >
                                Escolher este serviço
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="mt-5 rounded-xl border border-dashed border-zinc-700 bg-zinc-900 p-8 text-center">
                    <h4 class="font-semibold">Nenhum serviço disponível</h4>
                    <p class="mt-2 text-sm text-zinc-400">
                        Esta barbearia ainda não cadastrou serviços ativos.
                    </p>
                </div>
            @endforelse
        </section>

    </main>

</body>
</html>
