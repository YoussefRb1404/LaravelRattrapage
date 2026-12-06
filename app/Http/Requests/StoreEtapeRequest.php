<?php

namespace App\Http\Requests;

use App\Enums\TypeEtape;
use App\Models\EtapeTracabilite;
use App\Models\Produit;
use App\Rules\ChronologieEtapeRule;
use App\Rules\ProduitAppartientAuProducteurRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEtapeRequest extends FormRequest
{
    /**
     * Vérifie l'autorisation de création via EtapePolicy.
     */
    public function authorize(): bool
    {
        /** @var Produit|null $produit */
        $produit = $this->route('produit');

        return $this->user()?->can('create', [EtapeTracabilite::class, $produit]) ?? false;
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
     * Règles de validation pour la création d'une étape de traçabilité.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $produitId = $this->integer('produit_id') ?: null;
        $ordre = $this->integer('ordre') ?: null;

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
                new ChronologieEtapeRule($produitId, $ordre),
            ],
            'ordre' => [
                'required',
                'integer',
                'min:1',
                'max:50',
                Rule::unique('etapes_tracabilite', 'ordre')
                    ->where(fn ($query) => $query->where('produit_id', $produitId)),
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
                $produitId = $this->integer('produit_id');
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
        return [
            'produit_id' => 'produit parent',
            'type' => 'type d’étape',
            'lieu' => 'lieu',
            'date_etape' => 'date de l’étape',
            'ordre' => 'ordre',
            'acteur' => 'acteur',
            'description' => 'description',
            'distance_km' => 'distance parcourue',
            'co2_kg' => 'émission de CO₂',
        ];
    }

    /**
     * Messages d'erreur personnalisés en français.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'produit_id.required' => 'Veuillez sélectionner un produit parent.',
            'produit_id.integer' => 'L’identifiant du produit est invalide.',
            'produit_id.exists' => 'Le produit sélectionné est introuvable.',
            'type.required' => 'Le type d’étape est obligatoire.',
            'lieu.required' => 'Le lieu de l’étape est obligatoire.',
            'lieu.min' => 'Le lieu doit contenir au moins :min caractères.',
            'lieu.max' => 'Le lieu ne doit pas dépasser :max caractères.',
            'date_etape.required' => 'La date de l’étape est obligatoire.',
            'date_etape.date' => 'La date de l’étape n’est pas valide.',
            'date_etape.date_format' => 'La date de l’étape doit être au format AAAA-MM-JJ.',
            'date_etape.before_or_equal' => 'La date de l’étape ne peut pas être dans le futur.',
            'date_etape.after_or_equal' => 'La date de l’étape doit être postérieure ou égale au 01/01/2000.',
            'ordre.required' => 'L’ordre de l’étape est obligatoire.',
            'ordre.integer' => 'L’ordre doit être un nombre entier.',
            'ordre.min' => 'L’ordre doit être supérieur ou égal à 1.',
            'ordre.max' => 'L’ordre ne peut pas dépasser 50.',
            'ordre.unique' => 'Cet ordre est déjà utilisé pour ce produit.',
            'acteur.required' => 'L’acteur de l’étape est obligatoire.',
            'acteur.min' => 'Le nom de l’acteur doit contenir au moins :min caractères.',
            'acteur.max' => 'Le nom de l’acteur ne doit pas dépasser :max caractères.',
            'description.max' => 'La description ne doit pas dépasser :max caractères.',
            'distance_km.required' => 'La distance parcourue est obligatoire.',
            'distance_km.numeric' => 'La distance parcourue doit être un nombre valide.',
            'distance_km.min' => 'La distance parcourue ne peut pas être négative.',
            'distance_km.max' => 'La distance parcourue ne peut pas dépasser 20 000 km.',
            'distance_km.decimal' => 'La distance parcourue doit avoir au maximum 2 décimales.',
            'co2_kg.required' => 'L’émission de CO₂ est obligatoire.',
            'co2_kg.numeric' => 'L’émission de CO₂ doit être un nombre valide.',
            'co2_kg.min' => 'L’émission de CO₂ ne peut pas être négative.',
            'co2_kg.max' => 'L’émission de CO₂ ne peut pas dépasser 100 000 kg.',
            'co2_kg.decimal' => 'L’émission de CO₂ doit avoir au maximum 2 décimales.',
        ];
    }
}
