<?php

namespace App\Http\Controllers;

use App\Models\QueueEntry;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Salva a avaliação do cliente.
     */
    public function store(Request $request, int $queueEntryId)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $queueEntry = QueueEntry::where('id', $queueEntryId)
            ->where('client_id', Auth::id())
            ->where('status', 'completed')
            ->firstOrFail();

        if ($queueEntry->review()->exists()) {
            return back()->with('error', 'Você já avaliou este atendimento.');
        }

        Review::create([
            'queue_entry_id' => $queueEntry->id,
            'client_id' => Auth::id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()
            ->route('client.queue.my')
            ->with('success', 'Sua avaliação foi enviada com sucesso!');
    }
}
