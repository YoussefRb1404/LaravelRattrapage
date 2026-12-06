<?php

namespace App\Http\Requests;

use App\Enums\TypeEtape;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEtapeRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Règles de validation pour la création d'une étape de traçabilité.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'produit_id' => ['required', 'integer', 'exists:produits,id'],
            'ordre' => ['required', 'integer', 'min:1'],
            'type' => ['required', Rule::enum(TypeEtape::class)],
            'lieu' => ['required', 'string', 'max:255'],
            'date_etape' => ['required', 'date'],
            'acteur' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'distance_km' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'co2_kg' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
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
            'produit_id.exists' => 'Le produit sélectionné est introuvable.',
            'ordre.required' => 'L’ordre de l’étape est obligatoire.',
            'ordre.integer' => 'L’ordre doit être un nombre entier.',
            'ordre.min' => 'L’ordre doit être supérieur ou égal à 1.',
            'type.required' => 'Le type d’étape est obligatoire.',
            'lieu.required' => 'Le lieu de l’étape est obligatoire.',
            'date_etape.required' => 'La date de l’étape est obligatoire.',
            'date_etape.date' => 'La date saisie n’est pas valide.',
            'acteur.required' => 'L’acteur de l’étape est obligatoire.',
            'distance_km.required' => 'La distance parcourue est obligatoire.',
            'distance_km.min' => 'La distance ne peut pas être négative.',
            'distance_km.decimal' => 'La distance doit avoir au maximum deux décimales.',
            'co2_kg.required' => 'L’empreinte CO₂ est obligatoire.',
            'co2_kg.min' => 'L’empreinte CO₂ ne peut pas être négative.',
            'co2_kg.decimal' => 'L’empreinte CO₂ doit avoir au maximum deux décimales.',
        ];
    }
}
