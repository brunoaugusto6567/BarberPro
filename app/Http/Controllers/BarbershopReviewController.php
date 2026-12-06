<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\Review;

class BarbershopReviewController extends Controller
{
    public function index(int $barbershopId)
    {
        // Busca a barbearia.
        $barbershop = Barbershop::findOrFail($barbershopId);

        // Busca as avaliações vinculadas à barbearia.
        $baseQuery = Review::query()
            ->whereHas('queueEntry.barberShift', function ($query) use ($barbershopId) {
                $query->where('barbershop_id', $barbershopId);
            });

        // Calcula a média das notas.
        $averageRating = (clone $baseQuery)->avg('rating');

        // Conta quantas avaliações existem.
        $reviewsCount = (clone $baseQuery)->count();

        // Busca os comentários mais recentes.
        $reviews = $baseQuery
            ->with([
                'client',
                'queueEntry.service',
                'queueEntry.barberShift.barber',
            ])
            ->latest()
            ->paginate(10);

        return view('client.barbershop-reviews', compact(
            'barbershop',
            'reviews',
            'averageRating',
            'reviewsCount'
        ));
    }
}
