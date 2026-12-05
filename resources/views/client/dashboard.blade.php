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

        <h2 class="text-3xl font-bold">Encontre sua barbearia!</h2>

        <p class="mt-2 text-zinc-400">
            Escolha uma barbearia, encontre seu barbeiro e entre na fila.
        </p>

        <section class="mt-10 grid gap-5 md:grid-cols-2">

            <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6">
                <h3 class="text-lg font-semibold">Encontrar barbearias</h3>
                <p class="mt-2 text-sm text-zinc-400">
                    Descubra barbearias disponíveis na sua região.
                </p>
            </div>

            <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6">
                <h3 class="text-lg font-semibold">Minha fila</h3>
                <p class="mt-2 text-sm text-zinc-400">
                    Acompanhe sua posição e o tempo de espera.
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
