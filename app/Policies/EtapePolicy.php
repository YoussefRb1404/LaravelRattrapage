<?php

namespace App\Policies;

use App\Models\EtapeTracabilite;
use App\Models\Produit;
use App\Models\User;

class EtapePolicy
{
    /**
     * Détermine si l'utilisateur peut consulter la liste globale des étapes (admin uniquement).
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Détermine si l'utilisateur peut consulter une étape donnée.
     */
    public function view(?User $user, EtapeTracabilite $etape): bool
    {
        $produit = $etape->produit;

        if ($produit && $produit->statut === 'publie') {
            return true;
        }

        return $user !== null && $produit !== null && (
            $user->isAdmin()
            || ($user->isProducerApproved() && (int) $produit->user_id === (int) $user->id)
        );
    }

    /**
     * Détermine si l'utilisateur peut créer une étape (optionnellement pour un produit précis).
     */
    public function create(User $user, ?Produit $produit = null): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if (! $user->isProducerApproved()) {
            return false;
        }

        return $produit === null || (int) $produit->user_id === (int) $user->id;
    }

    /**
     * Détermine si l'utilisateur peut modifier une étape existante.
     */
    public function update(User $user, EtapeTracabilite $etape): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isProducerApproved()
            && $etape->produit !== null
            && (int) $etape->produit->user_id === (int) $user->id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer une étape existante.
     */
    public function delete(User $user, EtapeTracabilite $etape): bool
    {
        return $this->update($user, $etape);
    }
}
