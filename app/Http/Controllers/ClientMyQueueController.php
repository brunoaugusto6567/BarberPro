<?php

namespace App\Http\Controllers;

use App\Models\BarberShift;
use App\Models\QueueEntry;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClientMyQueueController extends Controller
{
    public function index()
    {
        // Fila atual do cliente
        $queueEntry = QueueEntry::with([
            'service',
            'barberShift.barber',
            'barberShift.barbershop',
        ])
            ->where('client_id', Auth::id())
            ->whereIn('status', [
                'waiting',
                'in_service',
                'skipped',
            ])
            ->latest('joined_at')
            ->first();

        // Atendimentos finalizados que ainda não foram avaliados
        $pendingReview = QueueEntry::with([
            'service',
            'barberShift.barber',
            'barberShift.barbershop',
        ])
            ->where('client_id', Auth::id())
            ->where('status', 'completed')
            ->whereDoesntHave('review')
            ->latest('completed_at')
            ->first();

        return view('client.my-queue', compact(
            'queueEntry',
            'pendingReview'
        ));
    }

    /**
     * Permite que o cliente saia da fila.
     */
    public function cancel()
    {
        $result = DB::transaction(function () {
            $entry = QueueEntry::where('client_id', Auth::id())
                ->whereIn('status', ['waiting', 'skipped', 'in_service'])
                ->latest('joined_at')
                ->lockForUpdate()
                ->first();

            if (!$entry) {
                return 'not_found';
            }

            if ($entry->status === 'in_service') {
                return 'in_service';
            }

            $shift = BarberShift::whereKey($entry->barber_shift_id)
                ->lockForUpdate()
                ->first();

            if (!$shift) {
                return 'not_found';
            }

            // Marca a entrada como cancelada.
            $entry->update([
                'status' => 'cancelled',
                'turn_started_at' => null,
            ]);

            // Reorganiza as posições dos clientes restantes.
            $remainingEntries = QueueEntry::where(
                'barber_shift_id',
                $shift->id
            )
                ->whereIn('status', ['waiting', 'skipped', 'in_service'])
                ->orderBy('position')
                ->lockForUpdate()
                ->get();

            foreach ($remainingEntries as $index => $remainingEntry) {
                $remainingEntry->update([
                    'position' => $index + 1,
                ]);
            }

            // Reinicia a tolerância quando não existe atendimento em andamento.
            $hasService = $remainingEntries->contains(
                fn ($item) => $item->status === 'in_service'
            );

            if (!$hasService) {
                QueueEntry::where('barber_shift_id', $shift->id)
                    ->whereIn('status', ['waiting', 'skipped'])
                    ->update([
                        'turn_started_at' => null,
                    ]);

                $first = QueueEntry::where('barber_shift_id', $shift->id)
                    ->whereIn('status', ['waiting', 'skipped'])
                    ->orderBy('position')
                    ->lockForUpdate()
                    ->first();

                if ($first) {
                    $first->update([
                        'status' => 'waiting',
                        'turn_started_at' => now(),
                    ]);
                }
            } else {
                // O próximo prazo começará quando o atendimento atual terminar.
                QueueEntry::where('barber_shift_id', $shift->id)
                    ->whereIn('status', ['waiting', 'skipped'])
                    ->update([
                        'turn_started_at' => null,
                    ]);
            }

            return 'success';
        });

        if ($result === 'not_found') {
            return back()->with('error', 'Você não possui uma entrada ativa na fila.');
        }

        if ($result === 'in_service') {
            return back()->with('error', 'Você não pode sair porque seu atendimento já começou.');
        }

        return back()->with('success', 'Você saiu da fila com sucesso!');
    }
}
