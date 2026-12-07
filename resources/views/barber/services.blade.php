<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços | BarberPro</title>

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
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-5">

            <a href="{{ route('barber.dashboard') }}"
               class="text-2xl font-black tracking-tight text-[#10264a] dark:text-white">
                Barber<span class="text-blue-600">Pro</span>
            </a>

            <div class="flex flex-wrap items-center gap-3">

                <button type="button"
                        data-theme-toggle
                        class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800 transition hover:bg-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-300 dark:hover:bg-slate-700">
                    Alternar tema
                </button>

                <a href="{{ route('barber.dashboard') }}"
                   class="rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50 dark:border-slate-700 dark:text-blue-300 dark:hover:bg-slate-800">
                    ← Voltar ao painel
                </a>

            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">

        {{-- Título --}}
        <div class="mb-8">
            <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                Gestão da barbearia
            </p>

            <h1 class="mt-2 text-3xl font-black">
                Meus serviços
            </h1>

            <p class="mt-2 text-slate-500 dark:text-slate-400">
                Cadastre e organize os serviços oferecidos pela sua barbearia.
            </p>
        </div>

        {{-- Mensagens --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                <p class="font-semibold">Confira os campos informados:</p>

                <ul class="mt-2 list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Cadastro de serviço --}}
        <section class="mb-10 rounded-2xl border border-blue-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#101b2e]">

            <div class="mb-6 flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl dark:bg-slate-800">
                    +
                </div>

                <div>
                    <h2 class="text-xl font-bold">
                        Cadastrar novo serviço
                    </h2>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Informe os dados do serviço que deseja oferecer.
                    </p>
                </div>
            </div>

            <form action="{{ route('barber.services.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-5">

                @csrf

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold">
                            Nome do serviço
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Ex.: Corte degradê"
                               required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">
                    </div>

                    <div>
                        <label for="price" class="mb-2 block text-sm font-semibold">
                            Preço (R$)
                        </label>

                        <input type="number"
                               id="price"
                               name="price"
                               value="{{ old('price') }}"
                               min="0.01"
                               step="0.01"
                               placeholder="Ex.: 35.00"
                               required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">
                    </div>

                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold">
                        Descrição
                    </label>

                    <textarea id="description"
                              name="description"
                              rows="3"
                              placeholder="Descreva o serviço (opcional)"
                              class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:focus:ring-blue-900">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="photo" class="mb-2 block text-sm font-semibold">
                        Foto do serviço (opcional)
                    </label>

                    <input type="file"
                           id="photo"
                           name="photo"
                           accept="image/*"
                           class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-700 file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-blue-800 dark:text-slate-400">

                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                        Imagem de até 5 MB.
                    </p>
                </div>

                <button type="submit"
                        class="rounded-xl bg-blue-700 px-6 py-3 font-bold text-white transition hover:bg-blue-800">
                    Cadastrar serviço
                </button>

            </form>
        </section>

        {{-- Lista de serviços --}}
        <section>

            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">
                        Catálogo
                    </p>

                    <h2 class="mt-1 text-xl font-bold">
                        Serviços cadastrados
                    </h2>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        {{ $services->count() }} serviço(s) encontrado(s).
                    </p>
                </div>

                <span class="rounded-full bg-blue-100 px-4 py-2 text-sm font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                    {{ $services->count() }} serviços
                </span>
            </div>

            @forelse ($services as $service)

                <article class="mb-5 overflow-hidden rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition hover:border-blue-300 dark:border-slate-800 dark:bg-[#101b2e] dark:hover:border-blue-700">

                    <div class="flex flex-col gap-5 md:flex-row">

                        {{-- Foto --}}
                        @if ($service->photo)

                            <img src="{{ asset('storage/' . $service->photo) }}"
                                 alt="{{ $service->name }}"
                                 class="h-40 w-full rounded-xl border border-blue-100 object-cover md:w-48 dark:border-slate-700">

                        @else

                            <div class="flex h-40 w-full items-center justify-center rounded-xl bg-blue-50 text-sm font-medium text-slate-400 md:w-48 dark:bg-slate-800">
                                Sem foto
                            </div>

                        @endif

                        {{-- Informações --}}
                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-3">

                                <h3 class="text-lg font-bold">
                                    {{ $service->name }}
                                </h3>

                                @if ($service->is_active)
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700 dark:bg-green-950/40 dark:text-green-400">
                                        Ativo
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                                        Inativo
                                    </span>
                                @endif

                            </div>

                            <p class="mt-3 text-2xl font-black text-blue-700 dark:text-blue-400">
                                R$ {{ number_format((float) $service->price, 2, ',', '.') }}
                            </p>

                            <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                                {{ $service->description ?: 'Sem descrição.' }}
                            </p>

                        </div>

                        {{-- Ações --}}
                        <div class="flex flex-wrap items-start gap-2">

                            <button type="button"
                                    onclick="document.getElementById('edit-service-{{ $service->id }}').classList.toggle('hidden')"
                                    class="rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50 dark:border-slate-700 dark:text-blue-300 dark:hover:bg-slate-800">
                                Editar
                            </button>

                            <form action="{{ route('barber.services.toggle', $service) }}"
                                  method="POST">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="rounded-xl px-4 py-2 text-sm font-semibold transition
                                        {{ $service->is_active
                                            ? 'bg-red-50 text-red-700 hover:bg-red-100 dark:bg-red-950/30 dark:text-red-400 dark:hover:bg-red-950/60'
                                            : 'bg-green-50 text-green-700 hover:bg-green-100 dark:bg-green-950/30 dark:text-green-400 dark:hover:bg-green-950/60' }}">

                                    {{ $service->is_active ? 'Desativar' : 'Ativar' }}

                                </button>

                            </form>

                        </div>

                    </div>

                    {{-- Edição do serviço --}}
                    <div id="edit-service-{{ $service->id }}"
                         class="mt-6 hidden border-t border-blue-100 pt-6 dark:border-slate-700">

                        <h4 class="mb-5 font-bold">
                            Editar serviço
                        </h4>

                        <form action="{{ route('barber.services.update', $service) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="space-y-5">

                            @csrf
                            @method('PUT')

                            <div class="grid gap-5 md:grid-cols-2">

                                <div>
                                    <label class="mb-2 block text-sm font-semibold">
                                        Nome
                                    </label>

                                    <input type="text"
                                           name="name"
                                           value="{{ $service->name }}"
                                           required
                                           class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold">
                                        Preço (R$)
                                    </label>

                                    <input type="number"
                                           name="price"
                                           value="{{ $service->price }}"
                                           min="0.01"
                                           step="0.01"
                                           required
                                           class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                </div>

                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold">
                                    Descrição
                                </label>

                                <textarea name="description"
                                          rows="3"
                                          class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 text-[#10264a] outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">{{ $service->description }}</textarea>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold">
                                    Trocar foto (opcional)
                                </label>

                                <input type="file"
                                       name="photo"
                                       accept="image/*"
                                       class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-700 file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-blue-800 dark:text-slate-400">
                            </div>

                            <button type="submit"
                                    class="rounded-xl bg-blue-700 px-6 py-3 font-bold text-white transition hover:bg-blue-800">
                                Salvar alterações
                            </button>

                        </form>

                    </div>

                </article>

            @empty

                <div class="rounded-2xl border border-dashed border-blue-200 bg-white px-6 py-12 text-center dark:border-slate-700 dark:bg-[#101b2e]">

                    <div class="text-4xl">✂️</div>

                    <h3 class="mt-4 text-lg font-bold">
                        Nenhum serviço cadastrado
                    </h3>

                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Comece adicionando os serviços oferecidos pela sua barbearia.
                    </p>

                </div>

            @endforelse

        </section>

    </main>

</body>
</html>
