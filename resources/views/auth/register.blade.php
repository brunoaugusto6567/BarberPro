<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta | BarberPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-white flex items-center justify-center px-4 py-10">

    <main class="w-full max-w-xl bg-zinc-900 border border-zinc-800 rounded-2xl p-8 shadow-2xl">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-wide">
                Barber<span class="text-amber-500">Pro</span>
            </h1>
            <p class="text-zinc-400 mt-2">Crie sua conta e faça parte da experiência.</p>
        </div>

        <h2 class="text-xl font-semibold mb-2">Criar conta</h2>
        <p class="text-sm text-zinc-400 mb-6">Escolha como deseja utilizar a plataforma.</p>

        @if ($errors->any())
            <div class="bg-red-950 border border-red-800 text-red-300 rounded-lg p-4 mb-5">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/cadastro') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm mb-2">Tipo de conta</label>
                <select name="role" id="role" required
                    class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 focus:border-amber-500 outline-none">
                    <option value="client" {{ old('role', 'client') == 'client' ? 'selected' : '' }}>Cliente</option>
                    <option value="barber" {{ old('role') == 'barber' ? 'selected' : '' }}>Barbeiro</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-2">Nome</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500">
                </div>

                <div>
                    <label class="block text-sm mb-2">Sobrenome</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500">
                </div>
            </div>

            <div>
                <label class="block text-sm mb-2">E-mail</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="block text-sm mb-2">Telefone (opcional)</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500">
            </div>

            <div id="location-fields" class="space-y-4">

                <div>
                    <label class="block text-sm mb-2">Estado</label>
                    <select name="state" id="state"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500">
                        <option value="">Selecione seu estado</option>
                        @php
                            $states = [
                                'Acre', 'Alagoas', 'Amapá', 'Amazonas',
                                'Bahia', 'Ceará', 'Distrito Federal',
                                'Espírito Santo', 'Goiás', 'Maranhão',
                                'Mato Grosso', 'Mato Grosso do Sul',
                                'Minas Gerais', 'Pará', 'Paraíba', 'Paraná',
                                'Pernambuco', 'Piauí', 'Rio de Janeiro',
                                'Rio Grande do Norte', 'Rio Grande do Sul',
                                'Rondônia', 'Roraima', 'Santa Catarina',
                                'São Paulo', 'Sergipe', 'Tocantins',
                            ];
                        @endphp

                        @foreach ($states as $state)
                            <option value="{{ $state }}"
                                {{ old('state') == $state ? 'selected' : '' }}>
                                {{ $state }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm mb-2">Cidade</label>
                        <input type="text" name="city" value="{{ old('city') }}"
                            placeholder="Digite sua cidade"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-sm mb-2">Bairro</label>
                        <input type="text" name="neighborhood" value="{{ old('neighborhood') }}"
                            placeholder="Digite seu bairro"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm mb-2">Senha</label>
                <input type="password" name="password" required
                    class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="block text-sm mb-2">Confirmar senha</label>
                <input type="password" name="password_confirmation" required
                    class="w-full bg-zinc-800 border border-zinc-700 rounded-lg p-3 outline-none focus:border-amber-500">
            </div>

            <button type="submit"
                class="w-full bg-amber-500 hover:bg-amber-400 text-black font-bold rounded-lg p-3 transition">
                Criar minha conta
            </button>
        </form>

        <p class="text-center text-sm text-zinc-400 mt-6">
            Já possui uma conta?
            <a href="{{ route('login') }}" class="text-amber-500 hover:underline">Entrar</a>
        </p>
    </main>

    <script>
        const role = document.getElementById('role');
        const locationFields = document.getElementById('location-fields');
        const locationInputs = locationFields.querySelectorAll('input, select');

        function updateFields() {
            const isClient = role.value === 'client';

            locationFields.style.display = isClient ? 'block' : 'none';

            locationInputs.forEach(input => {
                input.required = isClient;
                input.disabled = !isClient;
            });
        }

        role.addEventListener('change', updateFields);
        updateFields();
    </script>

</body>
</html>
