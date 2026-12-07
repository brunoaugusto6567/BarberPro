<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberPro | Cadastrar Barbearia</title>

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
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-6 py-5">

            <div>
                <a href="{{ route('barber.dashboard') }}"
                   class="text-2xl font-black tracking-tight text-[#10264a] dark:text-white">
                    Barber<span class="text-blue-600">Pro</span>
                </a>

                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Cadastro da barbearia
                </p>
            </div>

            <button type="button"
                    data-theme-toggle
                    class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800 transition hover:bg-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300 dark:hover:bg-slate-700">
                Alternar tema
            </button>

        </div>
    </header>

    <main class="mx-auto max-w-3xl px-6 py-10">

        <a href="{{ route('barber.dashboard') }}"
           class="text-sm font-semibold text-blue-700 transition hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
            ← Voltar ao painel
        </a>

        <div class="mb-8 mt-6">
            <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                Novo estabelecimento
            </p>

            <h1 class="mt-2 text-3xl font-black">
                Cadastre sua barbearia
            </h1>

            <p class="mt-2 text-slate-500 dark:text-slate-400">
                Informe os dados do estabelecimento para começar.
            </p>
        </div>

        {{-- Erros --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">

                <p class="font-semibold">
                    Não foi possível concluir o cadastro:
                </p>

                <ul class="mt-2 list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        {{-- Formulário --}}
        <form action="{{ route('barber.barbershop.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            {{-- Dados principais --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl dark:bg-slate-800">
                        ✂️
                    </div>

                    <div>
                        <h2 class="font-bold">Dados do estabelecimento</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Nome e localização
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold">
                            Nome da barbearia
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Ex.: Barbearia Central"
                               required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">
                    </div>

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

                    <div>
                        <label for="state" class="mb-2 block text-sm font-semibold">
                            Estado
                        </label>

                        <select id="state"
                                name="state"
                                required
                                class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">

                            <option value="">Selecione o estado</option>

                            @foreach ($states as $state)
                                <option value="{{ $state }}"
                                    {{ old('state') == $state ? 'selected' : '' }}>
                                    {{ $state }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">

                        <div>
                            <label for="city" class="mb-2 block text-sm font-semibold">
                                Cidade
                            </label>

                            <input type="text"
                                   id="city"
                                   name="city"
                                   value="{{ old('city') }}"
                                   placeholder="Sua cidade"
                                   required
                                   class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        </div>

                        <div>
                            <label for="neighborhood" class="mb-2 block text-sm font-semibold">
                                Bairro
                            </label>

                            <input type="text"
                                   id="neighborhood"
                                   name="neighborhood"
                                   value="{{ old('neighborhood') }}"
                                   placeholder="Seu bairro"
                                   required
                                   class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        </div>

                    </div>

                    <div>
                        <label for="street" class="mb-2 block text-sm font-semibold">
                            Rua e número
                        </label>

                        <input type="text"
                               id="street"
                               name="street"
                               value="{{ old('street') }}"
                               placeholder="Ex.: Rua das Flores, 123"
                               required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                    </div>

                    <div>
                        <label for="reference_point" class="mb-2 block text-sm font-semibold">
                            Ponto de referência
                            <span class="font-normal text-slate-400">(opcional)</span>
                        </label>

                        <input type="text"
                               id="reference_point"
                               name="reference_point"
                               value="{{ old('reference_point') }}"
                               placeholder="Ex.: Próximo à praça central"
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                    </div>

                </div>
            </section>

            {{-- Foto --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

                <div class="mb-5">
                    <h2 class="font-bold">Foto da barbearia</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Adicione uma imagem para apresentar seu estabelecimento.
                    </p>
                </div>

                <input type="file"
                       id="photo"
                       name="photo"
                       accept="image/*"
                       class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-700 file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-blue-800 dark:text-slate-400">

                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                    Envie uma imagem do estabelecimento. Campo opcional.
                </p>

            </section>

            {{-- Horários --}}
            <section class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl dark:bg-slate-800">
                        🕒
                    </div>

                    <div>
                        <h2 class="font-bold">Horário de funcionamento</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Defina quando a barbearia abre e fecha.
                        </p>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">

                    <div>
                        <label for="opening_time" class="mb-2 block text-sm font-semibold">
                            Horário de abertura
                        </label>

                        <select id="opening_time"
                                name="opening_time"
                                required
                                class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">

                            <option value="">Selecione o horário</option>

                        </select>
                    </div>

                    <div>
                        <label for="closing_time" class="mb-2 block text-sm font-semibold">
                            Horário de fechamento
                        </label>

                        <select id="closing_time"
                                name="closing_time"
                                required
                                class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">

                            <option value="">Selecione o horário</option>

                        </select>
                    </div>

                </div>

            </section>

            {{-- Botão --}}
            <button type="submit"
                    class="w-full rounded-xl bg-blue-700 px-6 py-4 font-bold text-white shadow-sm transition hover:bg-blue-800">
                Cadastrar barbearia
            </button>

        </form>

    </main>

    <script>
        function preencherHorarios(id, valorAntigo) {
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

                    if (valor === valorAntigo) {
                        option.selected = true;
                    }

                    select.appendChild(option);
                }
            }
        }

        preencherHorarios('opening_time', @json(old('opening_time')));
        preencherHorarios('closing_time', @json(old('closing_time')));
    </script>

</body>
</html>
