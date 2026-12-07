<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $client = Auth::user();

        $clientState = Str::lower(Str::ascii(trim($client->state ?? '')));
        $clientCity = Str::lower(Str::ascii(trim($client->city ?? '')));
        $clientNeighborhood = Str::lower(Str::ascii(trim($client->neighborhood ?? '')));

        // Busca barbeiros com expediente ativo ou em pausa.
        // Também conta os clientes aguardando em cada expediente.
        $barbershops = Barbershop::with([
            'barberShifts' => function ($query) {
                $query->whereIn('status', ['active', 'paused'])
                    ->with('barber')
                    ->withCount([
                        'queueEntries as waiting_count' => function ($queueQuery) {
                            $queueQuery->whereIn('status', ['waiting', 'skipped']);
                        },
                    ])
                    ->latest('started_at');
            },
        ])->get();

        // Calcula a média e a quantidade de avaliações por barbearia.
        $reviewsByShop = Review::query()
            ->join('queue_entries', 'reviews.queue_entry_id', '=', 'queue_entries.id')
            ->join('barber_shifts', 'queue_entries.barber_shift_id', '=', 'barber_shifts.id')
            ->selectRaw('barber_shifts.barbershop_id, AVG(reviews.rating) as average_rating, COUNT(reviews.id) as reviews_count')
            ->groupBy('barber_shifts.barbershop_id')
            ->get()
            ->keyBy('barbershop_id');

        // Classifica as barbearias por proximidade.
        $barbershops = $barbershops->map(function ($barbershop) use (
            $clientState,
            $clientCity,
            $clientNeighborhood,
            $reviewsByShop
        ) {
            $reviewData = $reviewsByShop->get($barbershop->id);

            $barbershop->average_rating = $reviewData
                ? round((float) $reviewData->average_rating, 1)
                : null;

            $barbershop->reviews_count = (int) ($reviewData->reviews_count ?? 0);

            $shopState = Str::lower(Str::ascii(trim($barbershop->state ?? '')));
            $shopCity = Str::lower(Str::ascii(trim($barbershop->city ?? '')));
            $shopNeighborhood = Str::lower(Str::ascii(trim($barbershop->neighborhood ?? '')));

            $sameState = $shopState === $clientState;
            $sameCity = $sameState && $shopCity === $clientCity;
            $sameNeighborhood = $sameCity && $shopNeighborhood === $clientNeighborhood;

            if ($sameNeighborhood) {
                $barbershop->proximity_order = 0;
                $barbershop->proximity_label = 'No seu bairro';
            } elseif ($sameCity) {
                $barbershop->proximity_order = 1;
                $barbershop->proximity_label = 'Na sua cidade';
            } elseif ($sameState) {
                $barbershop->proximity_order = 2;
                $barbershop->proximity_label = 'No seu estado';
            } else {
                $barbershop->proximity_order = 3;
                $barbershop->proximity_label = 'Outra localidade';
            }

            return $barbershop;
        })->sortBy('proximity_order')->values();

        return view('client.dashboard', compact('barbershops'));
    }
}
