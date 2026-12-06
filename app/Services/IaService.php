<?php

namespace App\Services;

use App\Exceptions\IaIndisponibleException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class IaService
{
    /**
     * Génère une réponse texte simple à partir d'un prompt système et d'un prompt utilisateur.
     */
    public function generer(string $systeme, string $prompt, int $maxOutputTokens = 800): string
    {
        $cacheKey = 'ia:generer:'.sha1($systeme.'|'.$prompt.'|'.$maxOutputTokens);

        return Cache::remember($cacheKey, (int) config('ia.cache_ttl', 3600), function () use ($systeme, $prompt, $maxOutputTokens): string {
            $payload = [
                'systemInstruction' => [
                    'parts' => [['text' => $systeme]],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [['text' => $prompt]],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => $maxOutputTokens,
                ],
            ];

            return $this->executerRequete($payload);
        });
    }

    /**
     * Génère une réponse JSON structurée (1 retry automatique si le JSON retourné est invalide).
     *
     * @param  array<string, mixed>|null  $schema
     * @return array<string, mixed>
     */
    public function genererJson(string $systeme, string $prompt, ?array $schema = null, int $maxOutputTokens = 1000): array
    {
        $generationConfig = [
            'temperature' => 0.2,
            'maxOutputTokens' => $maxOutputTokens,
            'responseMimeType' => 'application/json',
        ];

        if ($schema !== null) {
            $generationConfig['responseSchema'] = $schema;
        }

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $systeme]],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $prompt]],
                ],
            ],
            'generationConfig' => $generationConfig,
        ];

        for ($tentative = 0; $tentative < 2; $tentative++) {
            $texte = $this->executerRequete($payload);
            $decoded = json_decode(trim($texte), true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        throw new IaIndisponibleException('La réponse du service IA n’est pas un JSON valide.');
    }

    /**
     * Poursuit une conversation multi-tours (alternance des rôles "user" et "model").
     *
     * @param  array<int, array{role: string, text: string}>  $historique
     */
    public function converser(string $systeme, array $historique, int $maxOutputTokens = 600): string
    {
        $contents = [];

        foreach ($historique as $message) {
            $role = $message['role'] === 'model' ? 'model' : 'user';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => (string) $message['text']]],
            ];
        }

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $systeme]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.3,
                'maxOutputTokens' => $maxOutputTokens,
            ],
        ];

        return $this->executerRequete($payload);
    }

    /**
     * Exécute l'appel HTTP vers Gemini avec gestion du HTTP 429 (2 tentatives max) et des blocages.
     *
     * @param  array<string, mixed>  $payload
     */
    private function executerRequete(array $payload): string
    {
        $apiKey = (string) config('ia.api_key');
        $model = (string) config('ia.model');
        $timeout = (int) config('ia.timeout', 30);

        if ($apiKey === '' || $model === '') {
            throw new IaIndisponibleException('Le service IA n’est pas configuré.');
        }

        $url = rtrim((string) config('ia.base_url'), '/')."/{$model}:generateContent";
        $maxTentatives = 2;

        for ($tentative = 1; $tentative <= $maxTentatives; $tentative++) {
            try {
                /** @var Response $response */
                $response = Http::timeout($timeout)
                    ->withHeaders(['x-goog-api-key' => $apiKey])
                    ->acceptJson()
                    ->post($url, $payload);
            } catch (ConnectionException) {
                throw new IaIndisponibleException('Le service IA ne répond pas (délai dépassé).');
            }

            if ($response->status() === 429) {
                if ($tentative < $maxTentatives) {
                    // Backoff exponentiel léger (1s, puis 2s) sans bloquer excessivement en test/prod
                    usleep($tentative * 200000);

                    continue;
                }

                throw new IaIndisponibleException('Le service IA est momentanément saturé, réessayez dans une minute.');
            }

            if ($response->failed()) {
                throw new IaIndisponibleException('Le service IA est momentanément indisponible.');
            }

            return $this->extraireTexte($response->json() ?? []);
        }

        throw new IaIndisponibleException('Le service IA est momentanément saturé, réessayez dans une minute.');
    }

    /**
     * Extrait et valide le texte de la réponse Gemini.
     *
     * @param  array<string, mixed>  $data
     */
    private function extraireTexte(array $data): string
    {
        if (! empty($data['promptFeedback']['blockReason'])) {
            throw new IaIndisponibleException('La requête a été bloquée par le filtre de sécurité.');
        }

        $candidates = $data['candidates'] ?? [];
        if (empty($candidates) || ! is_array($candidates)) {
            throw new IaIndisponibleException('Aucune réponse générée par le service IA.');
        }

        $first = $candidates[0];
        if (($first['finishReason'] ?? null) === 'SAFETY') {
            throw new IaIndisponibleException('La réponse a été bloquée par le filtre de sécurité.');
        }

        $text = $first['content']['parts'][0]['text'] ?? null;
        if (! is_string($text) || trim($text) === '') {
            throw new IaIndisponibleException('La réponse générée par le service IA est vide.');
        }

        return trim($text);
    }
}
