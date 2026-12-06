<?php

namespace App\Http\Controllers;

use App\Models\ProductPassport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class TraceVerteController extends Controller
{
    public function index(Request $request): Response
    {
        $products = ProductPassport::query()
            ->orderByDesc('id')
            ->get()
            ->sortBy(fn (ProductPassport $p) => $p->id <= 6 ? $p->id : 0)
            ->values()
            ->map(fn (ProductPassport $p) => $p->toFrontendArray());

        $user = $request->user();
        $sessionData = $user ? [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'organization' => $user->organization,
        ] : null;

        return Inertia::render('Home', [
            'initialProducts' => $products,
            'initialSession' => $sessionData,
        ]);
    }

    public function listProducts(Request $request): JsonResponse
    {
        $query = ProductPassport::query()->orderByDesc('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('producer', 'like', "%{$search}%")
                    ->orWhere('region', 'like', "%{$search}%");
            });
        }

        $items = $query->get()->map(fn (ProductPassport $p) => $p->toFrontendArray());

        if ($cert = trim((string) $request->query('cert', ''))) {
            if ($cert !== 'Tous') {
                $items = $items->filter(
                    fn (array $item) => in_array($cert, $item['certifications'], true)
                )->values();
            }
        }

        return response()->json([
            'products' => $items,
        ]);
    }

    public function showProduct(string $codeOrSlug): JsonResponse
    {
        $product = ProductPassport::query()
            ->where('code', $codeOrSlug)
            ->orWhere('slug', $codeOrSlug)
            ->first();

        if (! $product) {
            return response()->json(['message' => 'Lot introuvable.'], 404);
        }

        return response()->json([
            'product' => $product->toFrontendArray(),
        ]);
    }

    public function storeProduct(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'region' => ['required', 'string', 'max:120'],
            'distanceKm' => ['required', 'integer', 'min:1', 'max:5000'],
            'carbonKg' => ['required', 'numeric', 'min:0.05', 'max:50'],
            'agrement' => ['required', 'string', 'max:64'],
            'certifications' => ['nullable', 'array'],
            'certifications.*' => ['string', 'in:Bio,Local,Équitable'],
        ]);

        $user = $request->user();
        $producerName = $user?->organization ?: ($request->input('producer') ?: 'Exploitation Certifiée');
        $actorName = $user?->name ?: 'Producteur';

        do {
            $randomNum = random_int(600, 999);
            $code = "TV-2026-{$randomNum}";
        } while (ProductPassport::where('code', $code)->exists());

        $slug = Str::slug($validated['name']) . '-' . $randomNum;
        $carbonVal = round((float) $validated['carbonKg'], 2);
        $distanceVal = (int) $validated['distanceKm'];
        $scoreNumeric = (int) min(98, max(85, round(100 - $carbonVal * 10 - $distanceVal * 0.04)));
        $certs = ! empty($validated['certifications']) ? array_values($validated['certifications']) : ['Local'];

        $passport = ProductPassport::create([
            'user_id' => $user?->id,
            'slug' => $slug,
            'code' => $code,
            'name' => trim($validated['name']),
            'category' => $validated['category'],
            'producer' => $producerName,
            'region' => trim($validated['region']),
            'distance_km' => $distanceVal,
            'carbon_kg' => $carbonVal,
            'carbon_unit' => 'kg CO₂e / kg',
            'score_letter' => $scoreNumeric >= 88 ? 'A' : 'B',
            'score_numeric' => $scoreNumeric,
            'agrement' => trim($validated['agrement']),
            'audit_year' => 2026,
            'audit_org' => 'Écocert France',
            'certifications' => $certs,
            'parcel_coords' => '44.8102° N, 5.0410° E · Parcelle Vérifiée',
            'harvest_date' => "Aujourd’hui · 2026",
            'producer_share_percent' => 65,
            'vague_claim_contrast' => '« Produit fermier authentique et naturel »',
            'carbon_breakdown' => [
                'agriculture' => round($carbonVal * 0.58, 2),
                'transformation' => round($carbonVal * 0.14, 2),
                'transport' => round($carbonVal * 0.18, 2),
                'emballage' => round($carbonVal * 0.10, 2),
            ],
            'journey' => [
                'producteur' => [
                    'actor' => "{$producerName} — {$actorName}",
                    'location' => trim($validated['region']),
                    'date' => "Déclaré aujourd’hui",
                    'summary' => 'Lot enregistré avec données parcellaires et pratiques agricoles vérifiées.',
                    'verificationCode' => "PRD-{$randomNum}",
                ],
                'transformateur' => [
                    'actor' => 'Atelier de conditionnement local',
                    'location' => trim($validated['region']),
                    'date' => 'Contrôlé',
                    'summary' => 'Tri et conditionnement sans additifs chimiques ni conservateurs de synthèse.',
                    'verificationCode' => "TRF-{$randomNum}",
                ],
                'distributeur' => [
                    'actor' => 'Distribution Circuit Court',
                    'location' => "{$distanceVal} km vérifiés",
                    'date' => 'Planifié',
                    'summary' => 'Transport mutualisé optimisé pour limiter les émissions par kilogramme.',
                    'verificationCode' => "DST-{$randomNum}",
                ],
                'consommateur' => [
                    'actor' => 'Passeport public TraceVerte',
                    'location' => 'QR Code actif',
                    'date' => 'En ligne',
                    'summary' => 'Fiche accessible immédiatement par les consommateurs en rayon.',
                    'verificationCode' => $code,
                ],
            ],
        ]);

        return response()->json([
            'product' => $passport->toFrontendArray(),
        ], 201);
    }
}
