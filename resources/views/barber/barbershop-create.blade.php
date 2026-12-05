
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberPro | Cadastrar Barbearia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-zinc-950 text-white">

    <header class="border-b border-zinc-800 px-6 py-5">
        <h1 class="text-2xl font-bold text-amber-500">BarberPro</h1>
        <p class="text-sm text-zinc-400">Cadastro da barbearia</p>
    </header>

    <main class="mx-auto max-w-3xl px-6 py-10">

        <a href="{{ route('barber.dashboard') }}"
           class="text-sm text-amber-500 hover:text-amber-400">
            ← Voltar ao painel
        </a>

        <h2 class="mt-6 text-3xl font-bold">Cadastre sua barbearia</h2>

        <p class="mt-2 text-zinc-400">
            Informe os dados do estabelecimento para começar.
        </p>

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-red-300">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('barber.barbershop.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="mt-8 space-y-5">

            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium">Nome da barbearia</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-900 p-3 outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Estado</label>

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

                <select name="state" required
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-900 p-3 outline-none focus:border-amber-500">
                    <option value="">Selecione o estado</option>

                    @foreach ($states as $state)
                        <option value="{{ $state }}"
                            {{ old('state') == $state ? 'selected' : '' }}>
                            {{ $state }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Cidade</label>
                <input type="text" name="city" value="{{ old('city') }}"
                    required
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-900 p-3 outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Bairro</label>
                <input type="text" name="neighborhood" value="{{ old('neighborhood') }}"
                    required
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-900 p-3 outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Rua e número</label>
                <input type="text" name="street" value="{{ old('street') }}"
                    required
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-900 p-3 outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Ponto de referência (opcional)</label>
                <input type="text" name="reference_point" value="{{ old('reference_point') }}"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-900 p-3 outline-none focus:border-amber-500">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Foto da barbearia (opcional)</label>
                <input type="file" name="photo" accept="image/*"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-900 p-3 text-sm">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium">Horário de abertura</label>
                    <select id="opening_time" name="opening_time" required
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-900 p-3 text-white">
                        <option value="">Selecione o horário</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">Horário de fechamento</label>
                    <select id="closing_time" name="closing_time" required
                        class="w-full rounded-lg border border-zinc-700 bg-zinc-900 p-3 text-white">
                        <option value="">Selecione o horário</option>
                    </select>
                </div>

            </div>

            <button type="submit"
                class="w-full rounded-lg bg-amber-500 px-6 py-3 font-bold text-black transition hover:bg-amber-400">
                Cadastrar barbearia
            </button>

        </form>

    </main>

    <script>
        function preencherHorarios(id) {
            const select = document.getElementById(id);

            for (let hora = 0; hora < 24; hora++) {
                for (let minuto = 0; minuto < 60; minuto += 30) {

                    const valor =
                        String(hora).padStart(2, '0') + ':' +
                        String(minuto).padStart(2, '0');

                    const hora12 = hora % 12 || 12;
                    const periodo = hora < 12 ? 'AM' : 'PM';

                    const texto =
                        String(hora12).padStart(2, '0') + ':' +
                        String(minuto).padStart(2, '0') + ' ' +
                        periodo;

                    const option = document.createElement('option');

                    option.value = valor;
                    option.textContent = texto;

                    if (valor === @json(old('opening_time')) && id === 'opening_time') {
                        option.selected = true;
                    }

                    if (valor === @json(old('closing_time')) && id === 'closing_time') {
                        option.selected = true;
                    }

                    select.appendChild(option);
                }
            }
        }

        preencherHorarios('opening_time');
        preencherHorarios('closing_time');
    </script>

</body>
</html>
