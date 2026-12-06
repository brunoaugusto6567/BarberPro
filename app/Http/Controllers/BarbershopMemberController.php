<?php

namespace App\Http\Controllers;

use App\Models\BarbershopMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarbershopMemberController extends Controller
{
    /**
     * Exibe a equipe e os convites da barbearia.
     */
    public function index()
    {
        $barbershop = Auth::user()
            ->barbershopsOwned()
            ->firstOrFail();

        $members = $barbershop->members()
            ->with('user')
            ->where('status', 'accepted')
            ->get();

        $pendingInvitations = $barbershop->members()
            ->with('user')
            ->where('status', 'pending')
            ->get();

        return view('barber.team', compact(
            'barbershop',
            'members',
            'pendingInvitations'
        ));
    }

    /**
     * Envia um convite para outro barbeiro.
     */
    public function invite(Request $request)
    {
        $barbershop = Auth::user()
            ->barbershopsOwned()
            ->firstOrFail();

        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $barber = \App\Models\User::where(
            'email',
            $validated['email']
        )
            ->where('role', 'barber')
            ->first();

        if (!$barber) {
            return back()->withErrors([
                'email' => 'Nenhum barbeiro cadastrado foi encontrado com esse e-mail.',
            ])->withInput();
        }

        if ($barber->id === Auth::id()) {
            return back()->withErrors([
                'email' => 'Você não pode convidar a si mesmo.',
            ])->withInput();
        }

        $existingInvitation = BarbershopMember::where(
            'barbershop_id',
            $barbershop->id
        )
            ->where('user_id', $barber->id)
            ->first();

        if ($existingInvitation) {
            return back()->withErrors([
                'email' => 'Esse barbeiro já possui um convite ou vínculo com sua barbearia.',
            ])->withInput();
        }

        BarbershopMember::create([
            'barbershop_id' => $barbershop->id,
            'user_id' => $barber->id,
            'invited_by' => Auth::id(),
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Convite enviado com sucesso!'
        );
    }
}
