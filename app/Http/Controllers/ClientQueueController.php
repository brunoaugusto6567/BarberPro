<?php

namespace App\Http\Controllers;

use App\Models\BarberShift;
use App\Models\QueueEntry;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClientQueueController extends Controller
{
    /**
     * Mostra os serviços da barbearia do barbeiro escolhido.
     */
    public function services(int $shiftId)
    {
        $barberShift = BarberShift::with(['barber', 'barbershop'])
            ->where('status', 'active')
            ->findOrFail($shiftId);

        $barbershop = $barberShift->barbershop;

        $services = $barbershop->services()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('client.services', compact(
            'barberShift',
            'barbershop',
            'services'
        ));
    }

    /**
     * Adiciona o cliente à fila.
     */
    public function join(Request $request, int $shiftId)
    {
        $validated = $request->validate([
            'service_id' => ['required', 'integer'],
        ]);

        $result = DB::transaction(function () use ($validated, $shiftId) {

            // Bloqueia o registro do cliente durante esta operação.
            User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            // Verifica se o cliente já está em alguma fila ativa.
            $alreadyInQueue = QueueEntry::where('client_id', Auth::id())
                ->whereIn('status', ['waiting', 'in_service', 'skipped'])
                ->exists();

            if ($alreadyInQueue) {
                return 'already_in_queue';
            }

            $barberShift = BarberShift::whereKey($shiftId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($barberShift->status !== 'active') {
                return 'inactive';
            }

            $service = Service::where('id', $validated['service_id'])
                ->where('barbershop_id', $barberShift->barbershop_id)
                ->where('is_active', true)
                ->first();

            if (!$service) {
                return 'invalid_service';
            }

            $lastPosition = QueueEntry::where('barber_shift_id', $barberShift->id)
                ->whereIn('status', ['waiting', 'in_service', 'skipped'])
                ->max('position');

            QueueEntry::create([
                'barber_shift_id' => $barberShift->id,
                'client_id' => Auth::id(),
                'service_id' => $service->id,
                'position' => ($lastPosition ?? 0) + 1,
                'status' => 'waiting',
                'joined_at' => now(),
            ]);

            return 'success';
        });

        if ($result === 'inactive') {
            return redirect()->route('client.dashboard')
                ->with('error', 'Este barbeiro não está mais recebendo clientes.');
        }

        if ($result === 'invalid_service') {
            return back()->with('error', 'O serviço selecionado não está disponível.');
        }

        if ($result === 'already_in_queue') {
            return back()->with('error', 'Você já está em uma fila. Saia da fila atual antes de entrar em outra.');
        }

        return redirect()->route('client.dashboard')
            ->with('success', 'Você entrou na fila com sucesso!');
    }
}
