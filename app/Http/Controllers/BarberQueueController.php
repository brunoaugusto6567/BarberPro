<?php

namespace App\Http\Controllers;

use App\Models\BarberShift;
use App\Models\QueueEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarberQueueController extends Controller
{
    public function index()
    {
        $barberShift = BarberShift::with('barbershop')
            ->where('barber_id', Auth::id())
            ->whereIn('status', ['active', 'paused'])
            ->latest('started_at')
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
     * Inicia o atendimento do primeiro cliente.
     */
    public function startService()
    {
        $result = DB::transaction(function () {
            $shift = $this->getOwnedShift();

            if ($shift->status !== 'active') {
                return 'inactive';
            }

            $hasService = QueueEntry::where('barber_shift_id', $shift->id)
                ->where('status', 'in_service')
                ->lockForUpdate()
                ->exists();

            if ($hasService) {
                return 'service_running';
            }

            $entry = QueueEntry::where('barber_shift_id', $shift->id)
                ->whereIn('status', ['waiting', 'skipped'])
                ->orderBy('position')
                ->lockForUpdate()
                ->first();

            if (!$entry) {
                return 'empty';
            }

            $entry->update([
                'status' => 'in_service',
                'service_started_at' => now(),
            ]);

            return 'success';
        });

        return $this->redirectWithResult($result);
    }

    /**
     * Finaliza o atendimento atual.
     */
    public function finishService()
    {
        $result = DB::transaction(function () {
            $shift = $this->getOwnedShift();

            $entry = QueueEntry::where('barber_shift_id', $shift->id)
                ->where('status', 'in_service')
                ->lockForUpdate()
                ->first();

            if (!$entry) {
                return 'no_service';
            }

            $entry->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $this->reorganizeQueue($shift);

            return 'success';
        });

        return $this->redirectWithResult($result);
    }

    /**
     * Passa o primeiro cliente após os 3 minutos.
     */
    public function skipClient()
    {
        $result = DB::transaction(function () {
            $shift = $this->getOwnedShift();

            if ($shift->status !== 'active') {
                return 'inactive';
            }

            $hasService = QueueEntry::where('barber_shift_id', $shift->id)
                ->where('status', 'in_service')
                ->exists();

            if ($hasService) {
                return 'service_running';
            }

            $entry = QueueEntry::where('barber_shift_id', $shift->id)
                ->whereIn('status', ['waiting', 'skipped'])
                ->orderBy('position')
                ->lockForUpdate()
                ->first();

            if (!$entry) {
                return 'empty';
            }

            if (!$entry->turn_started_at) {
                $entry->update(['turn_started_at' => now()]);
                return 'too_early';
            }

            if ($entry->turn_started_at->diffInSeconds(now()) < 180) {
                return 'too_early';
            }

            $lastPosition = QueueEntry::where('barber_shift_id', $shift->id)
                ->whereIn('status', ['waiting', 'skipped', 'in_service'])
                ->max('position');

            $entry->update([
                'status' => 'skipped',
                'position' => ($lastPosition ?? 0) + 1,
                'skip_count' => $entry->skip_count + 1,
                'turn_started_at' => null,
            ]);

            $this->prepareFirstClient($shift);

            return 'success';
        });

        return $this->redirectWithResult($result);
    }

    /**
     * Prepara o primeiro cliente e inicia sua tolerância.
     */
    private function prepareFirstClient(BarberShift $shift): void
    {
        DB::transaction(function () use ($shift) {
            $hasService = QueueEntry::where('barber_shift_id', $shift->id)
                ->where('status', 'in_service')
                ->exists();

            if ($hasService) {
                return;
            }

            $first = QueueEntry::where('barber_shift_id', $shift->id)
                ->whereIn('status', ['waiting', 'skipped'])
                ->orderBy('position')
                ->lockForUpdate()
                ->first();

            if (!$first) {
                return;
            }

            $first->update([
                'status' => 'waiting',
                'turn_started_at' => $first->turn_started_at ?? now(),
            ]);
        });
    }

    /**
     * Reorganiza as posições após finalizar um atendimento.
     */
    private function reorganizeQueue(BarberShift $shift): void
    {
        $entries = QueueEntry::where('barber_shift_id', $shift->id)
            ->whereIn('status', ['waiting', 'skipped'])
            ->orderBy('position')
            ->lockForUpdate()
            ->get();

        foreach ($entries as $index => $entry) {
            $entry->update([
                'position' => $index + 1,
            ]);
        }

        $this->prepareFirstClient($shift);
    }

    /**
     * Busca somente o expediente pertencente ao barbeiro conectado.
     */
    private function getOwnedShift(): BarberShift
    {
        return BarberShift::where('barber_id', Auth::id())
            ->whereIn('status', ['active', 'paused'])
            ->latest('started_at')
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function redirectWithResult(string $result)
    {
        $messages = [
            'success' => 'Operação realizada com sucesso!',
            'inactive' => 'Seu expediente não está ativo.',
            'service_running' => 'Finalize o atendimento atual primeiro.',
            'empty' => 'Não há clientes aguardando.',
            'no_service' => 'Não existe atendimento em andamento.',
            'too_early' => 'O cliente ainda está dentro do prazo de 3 minutos.',
        ];

        $type = $result === 'success' ? 'success' : 'error';

        return redirect()
            ->route('barber.queue.index')
            ->with($type, $messages[$result] ?? 'Não foi possível realizar a operação.');
    }
}
