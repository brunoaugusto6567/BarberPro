<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços | BarberPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">

    <header class="bg-gray-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
            <a href="{{ route('barber.dashboard') }}" class="text-2xl font-bold">
                Barber<span class="text-amber-400">Pro</span>
            </a>

            <a href="{{ route('barber.dashboard') }}"
               class="text-sm text-gray-300 transition hover:text-white">
                Voltar ao painel
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">

        <div class="mb-8">
            <p class="text-sm font-medium uppercase tracking-wider text-amber-600">
                Gestão da barbearia
            </p>

            <h1 class="mt-2 text-3xl font-bold text-gray-900">
                Meus serviços
            </h1>

            <p class="mt-2 text-gray-600">
                Cadastre e organize os serviços oferecidos pela sua barbearia.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                <p class="font-semibold">Confira os campos informados:</p>

                <ul class="mt-2 list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Cadastro de serviço -->
        <section class="mb-10 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900">
                    Cadastrar novo serviço
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Informe os dados do serviço que deseja oferecer.
                </p>
            </div>

            <form action="{{ route('barber.services.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-5">

                @csrf

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium">
                            Nome do serviço
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Ex.: Corte degradê"
                               required
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-100">
                    </div>

                    <div>
                        <label for="price" class="mb-2 block text-sm font-medium">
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
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-100">
                    </div>

                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-medium">
                        Descrição
                    </label>

                    <textarea id="description"
                              name="description"
                              rows="3"
                              placeholder="Descreva o serviço (opcional)"
                              class="w-full rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-100">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="photo" class="mb-2 block text-sm font-medium">
                        Foto do serviço (opcional)
                    </label>

                    <input type="file"
                           id="photo"
                           name="photo"
                           accept="image/*"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-gray-900 file:px-4 file:py-2 file:font-medium file:text-white hover:file:bg-gray-700">

                    <p class="mt-1 text-xs text-gray-500">
                        Imagem de até 5 MB.
                    </p>
                </div>

                <button type="submit"
                        class="rounded-xl bg-gray-900 px-6 py-3 font-semibold text-white transition hover:bg-gray-700">
                    Cadastrar serviço
                </button>

            </form>
        </section>

        <!-- Lista de serviços -->
        <section>

            <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-900">
                    Serviços cadastrados
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $services->count() }} serviço(s) encontrado(s).
                </p>
            </div>

            @forelse ($services as $service)

                <article class="mb-5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                    <div class="flex flex-col gap-5 md:flex-row">

                        @if ($service->photo)
                            <img src="{{ asset('storage/' . $service->photo) }}"
                                 alt="{{ $service->name }}"
                                 class="h-36 w-full rounded-xl object-cover md:w-44">
                        @else
                            <div class="flex h-36 w-full items-center justify-center rounded-xl bg-gray-100 text-sm text-gray-400 md:w-44">
                                Sem foto
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="text-lg font-bold text-gray-900">
                                    {{ $service->name }}
                                </h3>

                                @if ($service->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Ativo
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        Inativo
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 text-2xl font-bold text-amber-600">
                                R$ {{ number_format((float) $service->price, 2, ',', '.') }}
                            </p>

                            <p class="mt-2 text-sm text-gray-600">
                                {{ $service->description ?: 'Sem descrição.' }}
                            </p>

                        </div>

                        <div class="flex flex-wrap items-start gap-2">

                            <button type="button"
                                    onclick="document.getElementById('edit-service-{{ $service->id }}').classList.toggle('hidden')"
                                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold hover:bg-gray-50">
                                Editar
                            </button>

                            <form action="{{ route('barber.services.toggle', $service) }}"
                                  method="POST">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="rounded-lg px-4 py-2 text-sm font-semibold {{ $service->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
                                    {{ $service->is_active ? 'Desativar' : 'Ativar' }}
                                </button>

                            </form>

                        </div>

                    </div>

                    <!-- Edição do serviço -->
                    <div id="edit-service-{{ $service->id }}"
                         class="mt-6 hidden border-t border-gray-200 pt-6">

                        <h4 class="mb-4 font-bold text-gray-900">
                            Editar serviço
                        </h4>

                        <form action="{{ route('barber.services.update', $service) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="space-y-4">

                            @csrf
                            @method('PUT')

                            <div class="grid gap-4 md:grid-cols-2">

                                <div>
                                    <label class="mb-2 block text-sm font-medium">
                                        Nome
                                    </label>

                                    <input type="text"
                                           name="name"
                                           value="{{ $service->name }}"
                                           required
                                           class="w-full rounded-xl border border-gray-300 px-4 py-3">
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-medium">
                                        Preço (R$)
                                    </label>

                                    <input type="number"
                                           name="price"
                                           value="{{ $service->price }}"
                                           min="0.01"
                                           step="0.01"
                                           required
                                           class="w-full rounded-xl border border-gray-300 px-4 py-3">
                                </div>

                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">
                                    Descrição
                                </label>

                                <textarea name="description"
                                          rows="3"
                                          class="w-full rounded-xl border border-gray-300 px-4 py-3">{{ $service->description }}</textarea>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium">
                                    Trocar foto (opcional)
                                </label>

                                <input type="file"
                                       name="photo"
                                       accept="image/*"
                                       class="block w-full text-sm text-gray-600">
                            </div>

                            <button type="submit"
                                    class="rounded-xl bg-gray-900 px-6 py-3 font-semibold text-white hover:bg-gray-700">
                                Salvar alterações
                            </button>

                        </form>
                    </div>

                </article>

            @empty

                <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">

                    <h3 class="text-lg font-semibold text-gray-800">
                        Nenhum serviço cadastrado
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Comece adicionando os serviços oferecidos pela sua barbearia.
                    </p>

                </div>

            @endforelse

        </section>

    </main>

</body>
</html>
