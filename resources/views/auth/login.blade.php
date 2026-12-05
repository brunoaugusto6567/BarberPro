<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | BarberPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-white flex items-center justify-center px-4 py-10">

    <main class="w-full max-w-md bg-zinc-900 border border-zinc-800 rounded-2xl p-8 shadow-2xl">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold">
                Barber<span class="text-amber-500">Pro</span>
            </h1>
            <p class="text-zinc-400 mt-2">Bem-vindo de volta!</p>
        </div>

        <h2 class="text-xl font-semibold mb-2">Entrar na sua conta</h2>
        <p class="text-sm text-zinc-400 mb-6">Informe seus dados para continuar.</p>

        @if ($errors->any())
            <div class="bg-red-950 border border-red-800 text-red-300 rounded-lg p-4 mb-5">
                @foreach ($errors->all() as $error)
                    <p class="text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm mb-2">E-mail</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="seuemail@exemplo.com"
                    required
                    autofocus
                    class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500"
                >
            </div>

            <div>
                <label class="block text-sm mb-2">Senha</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Digite sua senha"
                    required
                    class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-amber-500 hover:bg-amber-400 text-black font-bold rounded-lg p-3 transition"
            >
                Entrar
            </button>
        </form>

        <p class="text-center text-sm text-zinc-400 mt-6">
            Ainda não possui uma conta?
            <a href="{{ route('register') }}" class="text-amber-500 hover:underline">
                Cadastre-se
            </a>
        </p>

    </main>

</body>
</html>
