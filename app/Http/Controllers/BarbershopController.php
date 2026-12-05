<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BarbershopController extends Controller
{
    private function normalizeState(string $state): ?string
    {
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

        foreach ($states as $officialState) {
            if (
                Str::lower(Str::ascii(trim($state))) ===
                Str::lower(Str::ascii($officialState))
            ) {
                return $officialState;
            }
        }

        return null;
    }

    public function create()
    {
        return view('barber.barbershop-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'neighborhood' => ['required', 'string', 'max:150'],
            'street' => ['required', 'string', 'max:255'],
            'reference_point' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
        ]);

        // Padroniza o estado informado pelo barbeiro
        $normalizedState = $this->normalizeState($validated['state']);

        if ($normalizedState === null) {
            return back()->withErrors([
                'state' => 'Informe um estado brasileiro válido.',
            ])->withInput();
        }

        $validated['state'] = $normalizedState;

        // Verifica se o barbeiro já possui uma barbearia
        if (Auth::user()->barbershopsOwned()->exists()) {
            return back()->withErrors([
                'name' => 'Você já possui uma barbearia cadastrada.',
            ])->withInput();
        }

        // Armazena a foto, caso tenha sido enviada
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('barbershops', 'public');
        }

        $validated['owner_id'] = Auth::id();

        // Cadastra a barbearia
        $barbershop = Barbershop::create($validated);

        // Gera o código único automaticamente
        $barbershop->code = 'BAR-' . str_pad(
            (string) $barbershop->id,
            6,
            '0',
            STR_PAD_LEFT
        );

        $barbershop->save();

        return redirect()
            ->route('barber.dashboard')
            ->with('success', 'Barbearia cadastrada com sucesso!');
    }
}
