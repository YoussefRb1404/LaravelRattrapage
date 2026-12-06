<?php

namespace App\Http\Requests;

use App\Enums\LabelProduit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProduitRequest extends FormRequest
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
        return (new StoreProduitRequest)->messages();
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
