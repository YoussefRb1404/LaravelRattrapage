<?php

namespace App\Http\Requests;

use App\Enums\LabelProduit;
use App\Models\Produit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProduitRequest extends FormRequest
{
    /**
     * Vérifie l'autorisation de mise à jour via ProduitPolicy.
     */
    public function authorize(): bool
    {
        /** @var Produit|null $produit */
        $produit = $this->route('produit');

        return $produit !== null && ($this->user()?->can('update', $produit) ?? false);
    }

    /**
     * Normalise les données avant validation (trim, espaces, virgule -> point).
     */
    protected function prepareForValidation(): void
    {
        $normalizeText = static fn (?string $value): ?string => $value === null
            ? null
            : preg_replace('/\s+/u', ' ', trim($value));

        $prix = $this->input('prix');
        if (is_string($prix)) {
            $prix = str_replace(',', '.', trim($prix));
        }

        $this->merge([
            'nom' => $normalizeText($this->input('nom')),
            'description' => $this->input('description') !== null ? trim((string) $this->input('description')) : null,
            'origine' => $normalizeText($this->input('origine')),
            'prix' => $prix,
        ]);
    }

    /**
     * Règles de validation pour la mise à jour d'un produit.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Produit|null $produit */
        $produit = $this->route('produit');
        $ownerId = $produit?->user_id ?? $this->user()?->id;

        return [
            'nom' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[\p{L}\p{N}\s\-\'\’]+$/u',
                Rule::unique('produits', 'nom')
                    ->where(fn ($query) => $query->where('user_id', $ownerId))
                    ->ignore($produit?->id),
            ],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'categorie' => ['required', Rule::in(StoreProduitRequest::CATEGORIES)],
            'origine' => ['required', 'string', 'min:2', 'max:100'],
            'prix' => ['required', 'numeric', 'min:0.01', 'max:99999.99', 'decimal:0,2'],
            'label' => ['required', Rule::enum(LabelProduit::class)],
            'statut' => ['required', 'in:brouillon,publie'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=300,min_height=300,max_width=4000,max_height=4000',
            ],
        ];
    }

    /**
     * Vérifie qu'un produit publié possède au moins une étape de traçabilité.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var Produit|null $produit */
                $produit = $this->route('produit');

                if ($this->input('statut') === 'publie' && ($produit === null || ! $produit->etapes()->exists())) {
                    $validator->errors()->add(
                        'statut',
                        'Un produit ne peut passer au statut publié que s’il possède au moins une étape de traçabilité.'
                    );
                }

                if (
                    $this->input('statut') === 'publie'
                    && ! $this->user()?->isAdmin()
                    && $produit?->analyseGreenwashing?->niveau === 'eleve'
                ) {
                    $validator->errors()->add(
                        'statut',
                        'Ce produit présente un risque élevé de greenwashing et nécessite une validation administrateur avant publication.'
                    );
                }
            },
        ];
    }

    /**
     * Messages d'erreur personnalisés en français.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StoreProduitRequest())->messages();
    }
}
