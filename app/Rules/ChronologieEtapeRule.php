<?php

namespace App\Rules;

use App\Models\EtapeTracabilite;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ChronologieEtapeRule implements ValidationRule
{
    public function __construct(
        private readonly ?int $produitId,
        private readonly ?int $ordre,
        private readonly ?int $ignoreEtapeId = null,
    ) {}

    /**
     * Vérifie que la date de l'étape est postérieure ou égale à celle de l'étape précédente du même produit.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->produitId || ! $this->ordre || ! is_string($value)) {
            return;
        }

        $previousEtape = EtapeTracabilite::query()
            ->where('produit_id', $this->produitId)
            ->where('ordre', '<', $this->ordre)
            ->when($this->ignoreEtapeId !== null, fn ($query) => $query->where('id', '!=', $this->ignoreEtapeId))
            ->orderByDesc('ordre')
            ->first();

        if ($previousEtape && $previousEtape->date_etape && $value < $previousEtape->date_etape->format('Y-m-d')) {
            $fail('La date de l’étape doit être postérieure ou égale à celle de l’étape précédente ('.$previousEtape->date_etape->format('d/m/Y').').');
        }
    }
}
