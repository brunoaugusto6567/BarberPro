<?php

namespace App\Http\Controllers;

use App\Models\QueueEntry;
use Illuminate\Support\Facades\Auth;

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
}
