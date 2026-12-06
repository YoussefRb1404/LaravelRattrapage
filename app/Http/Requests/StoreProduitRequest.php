<?php

namespace App\Http\Requests;

use App\Enums\LabelProduit;
use App\Models\Produit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreProduitRequest extends FormRequest
{
    /**
     * Liste des catégories autorisées pour un produit.
     *
     * @var list<string>
     */
    public const CATEGORIES = [
        'fruits',
        'legumes',
        'cereales',
        'produits_laitiers',
        'viandes',
        'poissons',
        'huiles',
        'miel',
        'autres',
    ];

    /**
     * Vérifie l'autorisation de création via ProduitPolicy.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Produit::class) ?? false;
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
     * Règles de validation pour la création d'un produit.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $ownerId = $this->user()?->id;

        return [
            'nom' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[\p{L}\p{N}\s\-\'\’]+$/u',
                Rule::unique('produits', 'nom')->where(fn ($query) => $query->where('user_id', $ownerId)),
            ],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'categorie' => ['required', Rule::in(self::CATEGORIES)],
            'origine' => ['required', 'string', 'min:2', 'max:100'],
            'prix' => ['required', 'numeric', 'min:0.01', 'max:99999.99', 'decimal:0,2'],
            'label' => ['required', Rule::enum(LabelProduit::class)],
            'statut' => ['required', 'in:brouillon,publie'],
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=300,min_height=300,max_width=4000,max_height=4000',
            ],
        ];
    }

    /**
     * Empêche la publication d'un produit nouvellement créé (aucune étape associée).
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('statut') === 'publie') {
                    $validator->errors()->add(
                        'statut',
                        'Un produit ne peut pas être publié sans au moins une étape de traçabilité.'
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
        return [
            'nom.required' => 'Le nom du produit est obligatoire.',
            'nom.min' => 'Le nom du produit doit contenir au moins :min caractères.',
            'nom.max' => 'Le nom du produit ne doit pas dépasser :max caractères.',
            'nom.regex' => 'Le nom du produit ne peut contenir que des lettres, chiffres, espaces, tirets et apostrophes.',
            'nom.unique' => 'Vous avez déjà un produit portant ce nom.',
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins :min caractères.',
            'description.max' => 'La description ne doit pas dépasser :max caractères.',
            'categorie.required' => 'La catégorie est obligatoire.',
            'categorie.in' => 'La catégorie sélectionnée est invalide.',
            'origine.required' => 'L’origine du produit est obligatoire.',
            'origine.min' => 'L’origine doit contenir au moins :min caractères.',
            'origine.max' => 'L’origine ne doit pas dépasser :max caractères.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.numeric' => 'Le prix doit être un nombre valide.',
            'prix.min' => 'Le prix doit être supérieur ou égal à 0,01 DT.',
            'prix.max' => 'Le prix ne doit pas dépasser 99 999,99 DT.',
            'prix.decimal' => 'Le prix doit être un nombre positif avec 2 décimales maximum.',
            'label.required' => 'Veuillez sélectionner un label.',
            'statut.required' => 'Veuillez sélectionner un statut.',
            'statut.in' => 'Le statut sélectionné est invalide.',
            'image.required' => 'L’image du produit est obligatoire lors de la création.',
            'image.image' => 'Le fichier doit être une image valide.',
            'image.mimes' => 'L’image doit être au format JPG, JPEG, PNG ou WEBP.',
            'image.max' => 'L’image ne doit pas dépasser 2 Mo.',
            'image.dimensions' => 'L’image doit mesurer entre 300x300 px et 4000x4000 px.',
        ];
    }
}
