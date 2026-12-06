<?php

namespace Tests\Unit;

use App\Exceptions\IaIndisponibleException;
use App\Services\IaService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IaServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Config::set('ia.api_key', 'test-api-key');
        Config::set('ia.model', 'gemini-test-model');
        Config::set('ia.timeout', 10);
    }

    public function test_generer_retourne_le_texte_gemini(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [['text' => 'Description générée avec succès.']],
                        ],
                        'finishReason' => 'STOP',
                    ],
                ],
            ], 200),
        ]);

        $service = new IaService();
        $resultat = $service->generer('Système', 'Prompt utilisateur');

        $this->assertSame('Description générée avec succès.', $resultat);
    }

    public function test_generer_json_reessaie_une_fois_si_json_invalide(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push(['candidates' => [['content' => ['parts' => [['text' => 'pas du json']]]]]])
                ->push(['candidates' => [['content' => ['parts' => [['text' => '{"score_risque":15,"niveau":"faible"}']]]]]]),
        ]);

        $service = new IaService();
        $resultat = $service->genererJson('Système', 'Analyser');

        $this->assertSame(15, $resultat['score_risque']);
        $this->assertSame('faible', $resultat['niveau']);
    }

    public function test_http_429_retourne_message_sature_apres_retries(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([], 429),
        ]);

        $this->expectException(IaIndisponibleException::class);
        $this->expectExceptionMessage('Le service IA est momentanément saturé, réessayez dans une minute.');

        (new IaService())->generer('Système', 'Prompt');
    }

    public function test_reponse_bloquee_par_safety_leve_exception(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['finishReason' => 'SAFETY'],
                ],
            ], 200),
        ]);

        $this->expectException(IaIndisponibleException::class);
        $this->expectExceptionMessage('La réponse a été bloquée par le filtre de sécurité.');

        (new IaService())->generer('Système', 'Prompt');
    }

    public function test_timeout_leve_exception_claire(): void
    {
        Http::fake(function (): void {
            throw new ConnectionException('Connection timed out');
        });

        $this->expectException(IaIndisponibleException::class);
        $this->expectExceptionMessage('Le service IA ne répond pas (délai dépassé).');

        (new IaService())->generer('Système', 'Prompt');
    }
}
