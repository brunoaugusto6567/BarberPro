<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberPro | Painel do Barbeiro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-white">

    <header class="border-b border-zinc-800 px-8 py-5">
        <h1 class="text-2xl font-bold text-amber-500">BarberPro</h1>
        <p class="text-sm text-zinc-400">Painel do Barbeiro</p>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">

        <h2 class="text-3xl font-bold">Bem-vindo ao BarberPro!</h2>
        <a href="{{ route('barber.barbershop.create') }}"
        class="mt-6 inline-block rounded-lg bg-amber-500 px-6 py-3 font-semibold text-black transition hover:bg-amber-400">
            + Cadastrar minha barbearia
        </a>
        <p class="mt-2 text-zinc-400">
            Gerencie sua barbearia e acompanhe seus atendimentos.
        </p>

        <section class="mt-10 grid gap-5 md:grid-cols-3">

            <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6">
                <h3 class="text-lg font-semibold">Minha barbearia</h3>
                <p class="mt-2 text-sm text-zinc-400">
                    Cadastre e gerencie sua barbearia.
                </p>
            </div>

            <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6">
                <h3 class="text-lg font-semibold">Minha equipe</h3>
                <p class="mt-2 text-sm text-zinc-400">
                    Gerencie os barbeiros da sua equipe.
                </p>
            </div>

            <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6">
                <h3 class="text-lg font-semibold">Minha fila</h3>
                <p class="mt-2 text-sm text-zinc-400">
                    Acompanhe os clientes aguardando atendimento.
                </p>
            </div>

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
