<?php

namespace App\Http\Controllers;

use App\Models\BarbershopMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarbershopMemberController extends Controller
{
    /**
     * Exibe a equipe e os convites da barbearia.
     */
    public function index()
    {
        $user = Auth::user();

        // Verifica se o usuário é o dono da barbearia.
        $barbershop = $user->barbershopsOwned()->first();

        $isOwner = $barbershop !== null;

        // Se não for dono, procura a equipe da qual participa.
        if (!$barbershop) {
            $membership = $user->barbershopMemberships()
                ->with('barbershop')
                ->where('status', 'accepted')
                ->first();

            $barbershop = $membership?->barbershop;
        }

        // Se não encontrar uma barbearia, retorna ao painel.
        if (!$barbershop) {
            return redirect()
                ->route('barber.dashboard')
                ->with('error', 'Você ainda não faz parte de uma equipe.');
        }

        // Busca o expediente do barbeiro autenticado.
        $barberShift = $user->barberShifts()
            ->whereIn('status', ['active', 'paused'])
            ->latest('started_at')
            ->first();

        // Busca os membros aceitos da barbearia.
        $members = $barbershop->members()
            ->with('user')
            ->where('status', 'accepted')
            ->get();

        // Busca os convites pendentes.
        $pendingInvitations = $barbershop->members()
            ->with('user')
            ->where('status', 'pending')
            ->get();

        return view('barber.team', compact(
            'barbershop',
            'members',
            'pendingInvitations',
            'isOwner',
            'barberShift'
        ));
    }

    /**
     * Envia um convite para outro barbeiro.
     */
    public function invite(Request $request)
    {
        // Somente o dono pode enviar convites.
        $barbershop = Auth::user()
            ->barbershopsOwned()
            ->firstOrFail();

        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $barber = User::where('email', $validated['email'])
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

        return back()->with('success', 'Convite enviado com sucesso!');
    }

    /**
     * Exibe os convites recebidos pelo barbeiro.
     */
    public function receivedInvitations()
    {
        $invitations = BarbershopMember::with([
            'barbershop',
            'inviter',
        ])
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('barber.invitations', compact('invitations'));
    }

    /**
     * Aceita um convite.
     */
    public function accept(int $invitationId)
    {
        $invitation = BarbershopMember::where('id', $invitationId)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrFail();

        $alreadyMember = BarbershopMember::where('user_id', Auth::id())
            ->where('status', 'accepted')
            ->exists();

        if ($alreadyMember) {
            return back()->with(
                'error',
                'Você já faz parte de uma equipe. Não é possível aceitar outro convite.'
            );
        }

        $invitation->update([
            'status' => 'accepted',
            'responded_at' => now(),
        ]);

        return back()->with(
            'success',
            'Convite aceito! Você agora faz parte da equipe.'
        );
    }

    /**
     * Recusa um convite.
     */
    public function decline(int $invitationId)
    {
        $invitation = BarbershopMember::where('id', $invitationId)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrFail();

        $invitation->update([
            'status' => 'declined',
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Convite recusado.');
    }

    /**
     * Exibe a barbearia da qual o barbeiro é membro.
     */
    public function myBarbershop()
    {
        $membership = BarbershopMember::with('barbershop')
            ->where('user_id', Auth::id())
            ->where('status', 'accepted')
            ->first();

        if (!$membership) {
            return redirect()
                ->route('barber.dashboard')
                ->with('error', 'Você ainda não faz parte de uma equipe.');
        }

        $barbershop = $membership->barbershop;

        return view('barber.my-barbershop', compact('barbershop'));
    }
}
