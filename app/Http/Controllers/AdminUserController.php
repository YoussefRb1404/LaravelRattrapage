<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::enum(Role::class)],
        ]);

        if ($request->user()->is($user) && $user->isAdmin() && $validated['role'] !== Role::Admin->value) {
            return back()->withErrors(['role' => 'Vous ne pouvez pas retirer vous-même le rôle administrateur.']);
        }

        $role = Role::from($validated['role']);
        $user->forceFill(['role' => $role])->save();

        return back()->with('status', 'Rôle utilisateur mis à jour.');
    }

    public function approveProducer(User $user): RedirectResponse
    {
        if (! $user->isProducteur()) {
            abort(422, 'Cet utilisateur n’est pas un producteur.');
        }

        $user->forceFill(['is_approved' => true])->save();

        return back()->with('status', 'Producteur validé.');
    }

    public function rejectProducer(User $user): RedirectResponse
    {
        if (! $user->isProducteur()) {
            abort(422, 'Cet utilisateur n’est pas un producteur.');
        }

        $user->forceFill(['is_approved' => false])->save();

        return back()->with('status', 'Demande producteur refusée.');
    }

    public function toggleSuspension(User $user): RedirectResponse
    {
        if ($requestUser = request()->user()) {
            if ($requestUser->is($user) && $user->isAdmin()) {
                return back()->withErrors(['account' => 'Vous ne pouvez pas suspendre votre propre compte administrateur.']);
            }
        }

        $user->forceFill(['is_suspended' => ! $user->is_suspended])->save();

        return back()->with('status', $user->is_suspended ? 'Compte suspendu.' : 'Compte réactivé.');
    }
}
