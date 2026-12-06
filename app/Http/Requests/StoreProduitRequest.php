<?php

namespace App\Http\Requests;

use App\Enums\LabelProduit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProduitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du produit est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'categorie.required' => 'La catégorie est obligatoire.',
            'origine.required' => 'L’origine du produit est obligatoire.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.decimal' => 'Le prix doit avoir au maximum deux décimales.',
            'image.image' => 'Le fichier doit être une image.',
            'image.max' => 'L’image ne doit pas dépasser 2 Mo.',
            'label.required' => 'Veuillez sélectionner un label.',
            'statut.required' => 'Veuillez sélectionner un statut.',
        ];
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'categorie' => ['required', 'string', 'max:100'],
            'origine' => ['required', 'string', 'max:255'],
            'prix' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'label' => ['required', Rule::enum(LabelProduit::class)],
            'statut' => ['required', 'in:brouillon,publie'],
        ];
    }
}
