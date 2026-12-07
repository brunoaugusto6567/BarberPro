<?php

namespace App\Http\Controllers;

use App\Models\BarberShift;
use App\Models\BarbershopMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarberShiftController extends Controller
{
    /**
     * Localiza a barbearia à qual o barbeiro pertence.
     */
    private function getBarbershop()
    {
        $user = Auth::user();

        // Verifica se é dono da barbearia.
        $barbershop = $user->barbershopsOwned()->first();

        if ($barbershop) {
            return $barbershop;
        }

        // Caso não seja dono, procura um vínculo aceito.
        $membership = BarbershopMember::where('user_id', $user->id)
            ->where('status', 'accepted')
            ->with('barbershop')
            ->first();

        if (!$membership || !$membership->barbershop) {
            abort(403, 'Você não pertence a uma barbearia.');
        }

        return $membership->barbershop;
    }

    /**
     * Inicia um novo expediente.
     */
    public function start()
    {
        $user = Auth::user();

        $barbershop = $this->getBarbershop();

        $existingShift = BarberShift::where('barber_id', $user->id)
            ->whereIn('status', ['active', 'paused'])
            ->exists();

        if ($existingShift) {
            return redirect()->route('barber.dashboard')
                ->with('error', 'Você já possui um expediente em andamento.');
        }

        BarberShift::create([
            'barbershop_id' => $barbershop->id,
            'barber_id' => $user->id,
            'started_at' => now(),
            'status' => 'active',
        ]);

        return redirect()->route('barber.dashboard')
            ->with('success', 'Expediente iniciado com sucesso!');
    }

    /**
     * Pausa o expediente.
     */
    public function pause(Request $request)
    {
        $request->validate([
            'pause_reason' => ['required', 'string', 'max:255'],
        ]);

        $shift = $this->getActiveShift();

        $shift->update([
            'status' => 'paused',
            'pause_reason' => $request->pause_reason,
            'paused_at' => now(),
        ]);

        return redirect()->route('barber.dashboard')
            ->with('success', 'Expediente pausado!');
    }

    /**
     * Retoma o expediente.
     */
    public function resume()
    {
        $shift = $this->getPausedShift();

        $shift->update([
            'status' => 'active',
            'pause_reason' => null,
            'paused_at' => null,
        ]);

        return redirect()->route('barber.dashboard')
            ->with('success', 'Expediente retomado!');
    }

    /**
     * Encerra o expediente.
     */
    public function finish()
    {
        $shift = BarberShift::where('barber_id', Auth::id())
            ->whereIn('status', ['active', 'paused'])
            ->firstOrFail();

        $shift->update([
            'status' => 'finished',
            'ended_at' => now(),
            'pause_reason' => null,
            'paused_at' => null,
        ]);

        return redirect()->route('barber.dashboard')
            ->with('success', 'Expediente encerrado!');
    }

    /**
     * Localiza o expediente ativo do barbeiro.
     */
    private function getActiveShift(): BarberShift
    {
        return BarberShift::where('barber_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();
    }

    /**
     * Localiza o expediente pausado do barbeiro.
     */
    private function getPausedShift(): BarberShift
    {
        return BarberShift::where('barber_id', Auth::id())
            ->where('status', 'paused')
            ->firstOrFail();
    }
}
