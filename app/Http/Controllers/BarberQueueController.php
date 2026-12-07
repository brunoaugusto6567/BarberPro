<?php

namespace App\Http\Controllers;

use App\Models\BarberShift;
use App\Models\QueueEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarberQueueController extends Controller
{
    /**
     * Exibe a fila do barbeiro.
     */
    public function index()
    {
        $user = Auth::user();

        $barberShift = BarberShift::where('barber_id', $user->id)
            ->whereIn('status', ['active', 'paused'])
            ->latest('started_at')
            ->with('barbershop')
            ->first();

        $queueEntries = collect();

        if ($barberShift) {
            $this->prepareFirstClient($barberShift);

            $queueEntries = $barberShift->queueEntries()
                ->with(['client', 'service'])
                ->whereIn('status', ['waiting', 'in_service', 'skipped'])
                ->orderBy('position')
                ->get();
        }

        return view('barber.queue', compact(
            'barberShift',
            'queueEntries'
        ));
    }

    /**
     * Garante que o primeiro cliente tenha o início da contagem.
     */
    private function prepareFirstClient(BarberShift $shift): void
    {
        $currentService = $shift->queueEntries()
            ->where('status', 'in_service')
            ->exists();

        if ($currentService) {
            return;
        }

        $firstWaiting = $shift->queueEntries()
            ->whereIn('status', ['waiting', 'skipped'])
            ->orderBy('position')
            ->first();

        if ($firstWaiting && !$firstWaiting->turn_started_at) {
            $firstWaiting->update([
                'status' => 'waiting',
                'turn_started_at' => now(),
            ]);
        }
    }

    /**
     * Inicia o atendimento do primeiro cliente.
     */
    public function start()
    {
        $user = Auth::user();

        DB::transaction(function () use ($user) {
            $shift = BarberShift::where('barber_id', $user->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->firstOrFail();

            $hasCurrentService = $shift->queueEntries()
                ->where('status', 'in_service')
                ->exists();

            if ($hasCurrentService) {
                return;
            }

            $firstWaiting = $shift->queueEntries()
                ->whereIn('status', ['waiting', 'skipped'])
                ->orderBy('position')
                ->lockForUpdate()
                ->first();

            if (!$firstWaiting) {
                return;
            }

            $firstWaiting->update([
                'status' => 'in_service',
                'turn_started_at' => now(),
            ]);
        });

        return back()->with('success', 'Atendimento iniciado!');
    }

    /**
     * Finaliza o atendimento atual.
     */
    public function finish()
    {
        $user = Auth::user();

        DB::transaction(function () use ($user) {
            $shift = BarberShift::where('barber_id', $user->id)
                ->whereIn('status', ['active', 'paused'])
                ->lockForUpdate()
                ->firstOrFail();

            $currentService = $shift->queueEntries()
                ->where('status', 'in_service')
                ->lockForUpdate()
                ->first();

            if (!$currentService) {
                return;
            }

            $currentService->update([
                'status' => 'completed',
                'finished_at' => now(),
            ]);

            $next = $shift->queueEntries()
                ->whereIn('status', ['waiting', 'skipped'])
                ->orderBy('position')
                ->first();

            if ($next) {
                $next->update([
                    'status' => 'waiting',
                    'turn_started_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Atendimento finalizado!');
    }

    /**
     * Passa o cliente após o prazo de três minutos.
     */
    public function skip()
    {
        $user = Auth::user();

        DB::transaction(function () use ($user) {
            $shift = BarberShift::where('barber_id', $user->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->firstOrFail();

            if ($shift->queueEntries()->where('status', 'in_service')->exists()) {
                return;
            }

            $firstWaiting = $shift->queueEntries()
                ->whereIn('status', ['waiting', 'skipped'])
                ->orderBy('position')
                ->lockForUpdate()
                ->first();

            if (!$firstWaiting || !$firstWaiting->turn_started_at) {
                return;
            }

            if ($firstWaiting->turn_started_at->diffInSeconds(now()) < 180) {
                return;
            }

            $lastPosition = $shift->queueEntries()
                ->whereIn('status', ['waiting', 'skipped'])
                ->max('position') ?? 0;

            $firstWaiting->update([
                'status' => 'skipped',
                'position' => $lastPosition + 1,
                'turn_started_at' => null,
            ]);

            $next = $shift->queueEntries()
                ->whereIn('status', ['waiting', 'skipped'])
                ->where('id', '!=', $firstWaiting->id)
                ->orderBy('position')
                ->first();

            if ($next) {
                $next->update([
                    'status' => 'waiting',
                    'turn_started_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Cliente passado para o final da fila.');
    }
}
