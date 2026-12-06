<?php

namespace App\Http\Requests;

use App\Models\Produit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GenererDescriptionRequest extends FormRequest
{
    /**
     * Seuls les producteurs validés et les administrateurs peuvent générer une description.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Produit::class) ?? false;
    }

    /**
     * Règles de validation pour la génération de description IA.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'min:3', 'max:100'],
            'mots_cles' => ['required', 'string', 'min:2', 'max:150'],
            'langue' => ['required', 'in:fr,en,ar'],
        ];
    }

    /**
     * Messages d'erreur en français.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Veuillez saisir le nom du produit avant de générer une description.',
            'mots_cles.required' => 'Veuillez saisir jusqu’à 3 mots-clés.',
            'langue.in' => 'La langue sélectionnée est invalide.',
        ];
    }
}
