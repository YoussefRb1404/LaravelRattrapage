<?php

namespace App\Http\Requests;

use App\Enums\TypeEtape;
use App\Models\EtapeTracabilite;
use App\Rules\ChronologieEtapeRule;
use App\Rules\ProduitAppartientAuProducteurRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateEtapeRequest extends FormRequest
{
    /**
     * Vérifie l'autorisation de mise à jour via EtapePolicy.
     */
    public function authorize(): bool
    {
        /** @var EtapeTracabilite|null $etape */
        $etape = $this->route('etape');

        return $etape !== null && ($this->user()?->can('update', $etape) ?? false);
    }

    /**
     * Normalise les données avant validation (trim et virgule -> point pour les décimaux).
     */
    protected function prepareForValidation(): void
    {
        $toDecimal = static function (mixed $value): mixed {
            return is_string($value) ? str_replace(',', '.', trim($value)) : $value;
        };

        $this->merge([
            'lieu' => $this->input('lieu') !== null ? trim((string) $this->input('lieu')) : null,
            'acteur' => $this->input('acteur') !== null ? trim((string) $this->input('acteur')) : null,
            'description' => $this->input('description') !== null ? trim((string) $this->input('description')) : null,
            'distance_km' => $toDecimal($this->input('distance_km')),
            'co2_kg' => $toDecimal($this->input('co2_kg')),
            'latitude' => $toDecimal($this->input('latitude')),
            'longitude' => $toDecimal($this->input('longitude')),
        ]);
    }

    /**
     * Règles de validation pour la mise à jour d'une étape de traçabilité.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var EtapeTracabilite|null $etape */
        $etape = $this->route('etape');
        $produitId = $this->integer('produit_id') ?: $etape?->produit_id;
        $ordre = $this->integer('ordre') ?: $etape?->ordre;

        return [
            'produit_id' => [
                'required',
                'integer',
                'exists:produits,id',
                new ProduitAppartientAuProducteurRule($this->user()),
            ],
            'type' => ['required', Rule::enum(TypeEtape::class)],
            'lieu' => ['required', 'string', 'min:2', 'max:150'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'date_etape' => [
                'required',
                'date',
                'date_format:Y-m-d',
                'before_or_equal:today',
                'after_or_equal:2000-01-01',
                new ChronologieEtapeRule($produitId, $ordre, $etape?->id),
            ],
            'ordre' => [
                'required',
                'integer',
                'min:1',
                'max:50',
                Rule::unique('etapes_tracabilite', 'ordre')
                    ->where(fn ($query) => $query->where('produit_id', $produitId))
                    ->ignore($etape?->id),
            ],
            'acteur' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'distance_km' => ['required', 'numeric', 'min:0', 'max:20000', 'decimal:0,2'],
            'co2_kg' => ['required', 'numeric', 'min:0', 'max:100000', 'decimal:0,2'],
        ];
    }

    /**
     * Règles métier complémentaires sur les types "ferme" et "magasin".
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var EtapeTracabilite|null $etape */
                $etape = $this->route('etape');
                $produitId = $this->integer('produit_id') ?: (int) $etape?->produit_id;
                $ordre = $this->integer('ordre');
                $type = (string) $this->input('type');
                $distance = (float) $this->input('distance_km', 0);

                if ($type === TypeEtape::Ferme->value && $distance > 0 && $ordre !== 1) {
                    $validator->errors()->add(
                        'distance_km',
                        'Une étape de type « Ferme » doit avoir une distance nulle (0 km) ou être la première étape (ordre 1).'
                    );
                }

                if ($produitId > 0 && $type === TypeEtape::Magasin->value) {
                    $hasLaterStep = EtapeTracabilite::query()
                        ->where('produit_id', $produitId)
                        ->where('ordre', '>', $ordre)
                        ->when($etape?->id !== null, fn ($query) => $query->where('id', '!=', $etape->id))
                        ->exists();

                    if ($hasLaterStep) {
                        $validator->errors()->add(
                            'type',
                            'Une étape de type « Magasin » doit être la dernière de la chaîne de traçabilité.'
                        );
                    }
                }
            },
        ];
    }

    /**
     * Noms lisibles des champs pour les messages d'erreur.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return (new StoreEtapeRequest())->attributes();
    }

    /**
     * Messages d'erreur personnalisés en français.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StoreEtapeRequest())->messages();
    }
}
