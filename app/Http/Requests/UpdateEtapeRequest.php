<?php

namespace App\Http\Requests;

use App\Enums\TypeEtape;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEtapeRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Règles de validation pour la mise à jour d'une étape de traçabilité.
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
        return (new StoreEtapeRequest())->messages();
    }
}
