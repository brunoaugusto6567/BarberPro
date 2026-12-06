<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * Exibe os serviços da barbearia do barbeiro.
     */
    public function index()
    {
        $barbershop = Auth::user()->barbershopsOwned()->first();

        if (!$barbershop) {
            return redirect()->route('barber.dashboard');
        }

        $services = $barbershop->services()
            ->orderBy('name')
            ->get();

        return view('barber.services', compact('barbershop', 'services'));
    }

    /**
     * Cadastra um novo serviço.
     */
    public function store(Request $request)
    {
        $barbershop = Auth::user()->barbershopsOwned()->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('services', 'public');
        }

        $barbershop->services()->create($validated);

        return redirect()->route('barber.services.index')
            ->with('success', 'Serviço cadastrado com sucesso!');
    }

    /**
     * Atualiza um serviço existente.
     */
    public function update(Request $request, Service $service)
    {
        $barbershop = Auth::user()->barbershopsOwned()->firstOrFail();

        abort_unless($service->barbershop_id === $barbershop->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('photo')) {
            if ($service->photo) {
                Storage::disk('public')->delete($service->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('services', 'public');
        }

        $service->update($validated);

        return redirect()->route('barber.services.index')
            ->with('success', 'Serviço atualizado com sucesso!');
    }

    /**
     * Ativa ou desativa um serviço.
     */
    public function toggleStatus(Service $service)
    {
        $barbershop = Auth::user()->barbershopsOwned()->firstOrFail();

        abort_unless($service->barbershop_id === $barbershop->id, 403);

        $service->update([
            'is_active' => !$service->is_active,
        ]);

        return redirect()->route('barber.services.index')
            ->with('success', 'Status do serviço atualizado!');
    }
}
