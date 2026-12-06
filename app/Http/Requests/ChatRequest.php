<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChatRequest extends FormRequest
{
    /**
     * Tout visiteur (connecté ou invité) peut utiliser le chatbot.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation du message utilisateur (500 caractères max).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reset' => ['nullable', 'boolean'],
            'message' => ['required_without:reset', 'nullable', 'string', 'min:2', 'max:500'],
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
            'message.required_without' => 'Veuillez saisir une question.',
            'message.min' => 'Votre question doit contenir au moins :min caractères.',
            'message.max' => 'Votre question ne doit pas dépasser :max caractères.',
        ];
    }
}
