<?php

namespace App\Rules;

use App\Models\Produit;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ProduitAppartientAuProducteurRule implements ValidationRule
{
    public function __construct(
        private readonly ?User $user,
    ) {}

    /**
     * Vérifie que le produit sélectionné appartient bien au producteur connecté (sauf administrateur).
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->user || $this->user->isAdmin() || ! $value) {
            return;
        }

        $produit = Produit::query()->find($value);

        if ($produit && (int) $produit->user_id !== (int) $this->user->id) {
            $fail('Le produit sélectionné ne vous appartient pas.');
        }
    }
}
