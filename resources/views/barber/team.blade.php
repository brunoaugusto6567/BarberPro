
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha equipe | BarberPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <header class="bg-gray-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
            <a href="{{ route('barber.dashboard') }}" class="text-2xl font-bold">
                Barber<span class="text-amber-400">Pro</span>
            </a>

            <a href="{{ route('barber.dashboard') }}"
               class="text-sm text-gray-300 hover:text-white">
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
                Minha equipe
            </h1>

            <p class="mt-2 text-gray-600">
                Gerencie os barbeiros que trabalham na sua barbearia.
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

        <section class="mb-10 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

            <h2 class="text-xl font-bold text-gray-900">
                Convidar barbeiro
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Informe o e-mail de um barbeiro já cadastrado no BarberPro.
            </p>

            <form action="{{ route('barber.team.invite') }}"
                  method="POST"
                  class="mt-6 flex flex-col gap-4 sm:flex-row">
                @csrf

                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="E-mail do barbeiro"
                       required
                       class="min-w-0 flex-1 rounded-xl border border-gray-300 px-4 py-3 outline-none focus:border-amber-500">

                <button type="submit"
                        class="rounded-xl bg-gray-900 px-6 py-3 font-semibold text-white hover:bg-gray-700">
                    Enviar convite
                </button>
            </form>

        </section>

        <section class="mb-10">

            <h2 class="mb-5 text-xl font-bold text-gray-900">
                Convites pendentes
            </h2>

            @forelse ($pendingInvitations as $invitation)
                <article class="mb-3 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <h3 class="font-semibold text-gray-900">
                        {{ $invitation->user->first_name }}
                        {{ $invitation->user->last_name }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ $invitation->user->email }}
                    </p>

                    <span class="mt-3 inline-block rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                        Aguardando resposta
                    </span>

                </article>
            @empty
                <p class="rounded-xl border border-dashed border-gray-300 bg-white p-6 text-center text-gray-500">
                    Nenhum convite pendente.
                </p>
            @endforelse

        </section>

        <section>

            <h2 class="mb-5 text-xl font-bold text-gray-900">
                Barbeiros da equipe
            </h2>

            @forelse ($members as $member)
                <article class="mb-3 flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    @if ($member->user->photo)
                        <img src="{{ asset('storage/' . $member->user->photo) }}"
                             alt="Foto do barbeiro"
                             class="h-14 w-14 rounded-full object-cover">
                    @else
                        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-900 font-bold text-white">
                            {{ strtoupper(substr($member->user->first_name, 0, 1)) }}
                        </div>
                    @endif

                    <div>
                        <h3 class="font-semibold text-gray-900">
                            {{ $member->user->first_name }}
                            {{ $member->user->last_name }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            {{ $member->user->email }}
                        </p>
                    </div>

                </article>
            @empty
                <p class="rounded-xl border border-dashed border-gray-300 bg-white p-6 text-center text-gray-500">
                    Você ainda não possui outros barbeiros na equipe.
                </p>
            @endforelse

        </section>

    </main>

</body>
</html>
