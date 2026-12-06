<?php

namespace App\Http\Controllers;

use App\Models\EtapeTracabilite;
use App\Models\ProductPassport;
use App\Models\Produit;
use App\Models\User;
use App\Services\StatistiquesService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function consumer(Request $request): View
    {
        $user = $request->user();

        $favorites = $user->belongsToMany(
            ProductPassport::class,
            'product_favorites',
            'user_id',
            'product_passport_id'
        )->latest('product_favorites.created_at')->get();

        $history = $user->belongsToMany(
            ProductPassport::class,
            'product_views',
            'user_id',
            'product_passport_id'
        )->withPivot('viewed_at')->latest('product_views.viewed_at')->take(20)->get();

        return view('dashboards.consumer', [
            'favorites' => $favorites,
            'history' => $history,
            'passportCount' => ProductPassport::query()->count(),
            'catalogueCount' => Produit::query()->publie()->count(),
        ]);
    }

    public function producer(Request $request, StatistiquesService $statistiquesService): View
    {
        $user = $request->user();

        $products = ProductPassport::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboards.producer', [
            'products' => $products,
            'approved' => $user->isProducerApproved(),
            'catalogueProduits' => $user->produits()->latest()->take(6)->get(),
            'catalogueCount' => $user->produits()->count(),
            'stats' => $statistiquesService->obtenirPour($user),
        ]);
    }

    public function admin(Request $request, StatistiquesService $statistiquesService): View
    {
        $role = trim((string) $request->query('role', ''));
        $search = trim((string) $request->query('q', ''));
        $certFilter = trim((string) $request->query('cert', ''));

        $usersQuery = User::query()->latest();

        if ($role !== '') {
            $usersQuery->where('role', $role);
        }

        if ($search !== '') {
            $usersQuery->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('organization', 'like', "%{$search}%");
            });
        }

        $passports = ProductPassport::query()
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('producer', 'like', "%{$search}%")
                        ->orWhere('region', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $produits = Produit::query()
            ->with(['user', 'etapes'])
            ->withSum('etapes', 'co2_kg')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('nom', 'like', "%{$search}%")
                        ->orWhere('origine', 'like', "%{$search}%")
                        ->orWhere('categorie', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $lots = collect()
            ->concat($passports->map(function (ProductPassport $p): array {
                return [
                    'code' => '#'.$p->code,
                    'name' => $p->name,
                    'origin' => trim($p->producer.($p->region ? " ({$p->region})" : '')),
                    'stage' => '4/4 · Consommateur',
                    'certifications' => $p->certifications ?? [],
                    'carbon_kg' => (float) $p->carbon_kg,
                    'verified' => ! empty($p->agrement),
                    'alert' => empty($p->agrement),
                    'url' => null,
                ];
            }))
            ->concat($produits->map(function (Produit $p): array {
                $stepCount = $p->etapes->count();
                $lastStep = $p->etapes->last();
                $stageLabel = $lastStep
                    ? min(4, $stepCount).'/4 · '.$lastStep->type->label()
                    : '0/4 · En attente';
                $labelName = $p->label?->label();
                $certs = ($labelName && $labelName !== 'Sans label') ? [$labelName] : [];
                $isVerified = $p->statut === 'publie' && $stepCount > 0;

                return [
                    'code' => '#PRD-'.str_pad((string) $p->id, 4, '0', STR_PAD_LEFT),
                    'name' => $p->nom,
                    'origin' => ($p->user?->organization ?: $p->user?->name ?: 'Producteur')." ({$p->origine})",
                    'stage' => $stageLabel,
                    'certifications' => $certs,
                    'carbon_kg' => (float) ($p->etapes_sum_co2_kg ?? 0),
                    'verified' => $isVerified,
                    'alert' => ! $isVerified,
                    'url' => route('produits.show', $p),
                ];
            }));

        if ($certFilter === 'Alertes') {
            $lots = $lots->filter(fn (array $lot) => $lot['alert'])->values();
        } elseif ($certFilter !== '') {
            $lots = $lots->filter(fn (array $lot) => in_array($certFilter, $lot['certifications'], true))->values();
        }

        $passportCount = ProductPassport::query()->count();
        $catalogueCount = Produit::query()->count();
        $totalLotsCount = $passportCount + $catalogueCount;
        $pendingProducerCount = User::query()->where('role', 'producteur')->where('is_approved', false)->count();
        $draftProduitCount = Produit::query()->where('statut', 'brouillon')->count();
        $alertCount = $pendingProducerCount + $draftProduitCount;

        $verifiedLotsCount = $passportCount + Produit::query()->where('statut', 'publie')->count();
        $complianceRate = $totalLotsCount > 0
            ? round(($verifiedLotsCount / $totalLotsCount) * 100, 1)
            : 100.0;

        $avgCarbon = (float) (ProductPassport::query()->avg('carbon_kg') ?? 0);

        $stageCounts = [
            'producteur' => $passportCount + EtapeTracabilite::query()->where('type', 'ferme')->count(),
            'transformateur' => $passportCount + EtapeTracabilite::query()->where('type', 'transformation')->count(),
            'distributeur' => $passportCount + EtapeTracabilite::query()->whereIn('type', ['transport', 'distribution'])->count(),
            'consommateur' => $passportCount + EtapeTracabilite::query()->where('type', 'magasin')->count(),
        ];

        return view('dashboards.admin', [
            'users' => $usersQuery->paginate(20)->withQueryString(),
            'roleFilter' => $role,
            'search' => $search,
            'certFilter' => $certFilter,
            'producerCount' => User::query()->where('role', 'producteur')->count(),
            'pendingProducerCount' => $pendingProducerCount,
            'totalUsersCount' => User::query()->count(),
            'catalogueCount' => $catalogueCount,
            'totalLotsCount' => $totalLotsCount,
            'complianceRate' => $complianceRate,
            'avgCarbon' => $avgCarbon,
            'alertCount' => $alertCount,
            'stageCounts' => $stageCounts,
            'lots' => $lots->take(10),
            'allLotsCount' => $totalLotsCount,
            'stats' => $statistiquesService->obtenirPour(null),
        ]);
    }
}
