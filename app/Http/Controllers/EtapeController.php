<?php

namespace App\Http\Controllers;

use App\Enums\TypeEtape;
use App\Http\Requests\StoreEtapeRequest;
use App\Http\Requests\UpdateEtapeRequest;
use App\Models\EtapeTracabilite;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EtapeController extends Controller
{
    /**
     * Affiche la liste ordonnée des étapes d'un produit donné (avec jointure sur le produit).
     */
    public function index(Produit $produit): View
    {
        $this->ensureCanManageProduit(request()->user(), $produit);

        $etapes = EtapeTracabilite::query()
            ->join('produits', 'produits.id', '=', 'etapes_tracabilite.produit_id')
            ->where('etapes_tracabilite.produit_id', $produit->id)
            ->select(
                'etapes_tracabilite.*',
                'produits.nom as produit_nom',
                'produits.slug as produit_slug'
            )
            ->orderBy('etapes_tracabilite.ordre')
            ->orderBy('etapes_tracabilite.id')
            ->get();

        return view('etapes.index', [
            'produit' => $produit,
            'etapes' => $etapes,
        ]);
    }

    /**
     * Page globale d'administration listant toutes les étapes avec jointure et filtre par produit.
     */
    public function globalIndex(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $produitId = $request->integer('produit_id');
        $typeFilter = trim((string) $request->query('type', ''));

        $etapes = EtapeTracabilite::query()
            ->join('produits', 'produits.id', '=', 'etapes_tracabilite.produit_id')
            ->whereNull('produits.deleted_at')
            ->select(
                'etapes_tracabilite.*',
                'produits.nom as produit_nom',
                'produits.slug as produit_slug',
                'produits.origine as produit_origine'
            )
            ->when($produitId > 0, fn ($query) => $query->where('etapes_tracabilite.produit_id', $produitId))
            ->when($typeFilter !== '', fn ($query) => $query->where('etapes_tracabilite.type', $typeFilter))
            ->orderBy('produits.nom')
            ->orderBy('etapes_tracabilite.ordre')
            ->paginate(15)
            ->withQueryString();

        $produits = Produit::query()
            ->orderBy('nom')
            ->get(['id', 'nom', 'slug']);

        return view('etapes.all', [
            'etapes' => $etapes,
            'produits' => $produits,
            'types' => TypeEtape::cases(),
            'selectedProduitId' => $produitId,
            'selectedType' => $typeFilter,
        ]);
    }

    /**
     * Affiche le formulaire de création d'une étape (produit pré-sélectionné et ordre auto-incrémenté).
     */
    public function create(Request $request, ?Produit $produit = null): View
    {
        $user = $request->user();
        abort_unless($user && ($user->isAdmin() || $user->isProducerApproved()), 403);

        if ($produit) {
            $this->ensureCanManageProduit($user, $produit);
        }

        $produits = $this->accessibleProduits($user);
        $selectedProduit = $produit
            ?? ($request->integer('produit_id') > 0 ? $produits->firstWhere('id', $request->integer('produit_id')) : null)
            ?? $produits->first();

        $nextOrderByProduit = $produits->mapWithKeys(function (Produit $item): array {
            $maxOrdre = (int) EtapeTracabilite::query()
                ->where('produit_id', $item->id)
                ->max('ordre');

            return [$item->id => $maxOrdre + 1];
        });

        $defaultOrdre = $selectedProduit
            ? ($nextOrderByProduit->get($selectedProduit->id) ?? 1)
            : 1;

        return view('etapes.create', [
            'produit' => $selectedProduit,
            'produits' => $produits,
            'types' => TypeEtape::cases(),
            'defaultOrdre' => $defaultOrdre,
            'nextOrderByProduit' => $nextOrderByProduit,
        ]);
    }

    /**
     * Enregistre une nouvelle étape de traçabilité en base de données.
     */
    public function store(StoreEtapeRequest $request, ?Produit $produit = null): RedirectResponse
    {
        $data = $request->validated();
        $targetProduit = Produit::query()->findOrFail($data['produit_id']);

        $this->ensureCanManageProduit($request->user(), $targetProduit);

        if (empty($data['ordre'])) {
            $data['ordre'] = ((int) EtapeTracabilite::query()
                ->where('produit_id', $targetProduit->id)
                ->max('ordre')) + 1;
        }

        $targetProduit->etapes()->create($data);

        return redirect()
            ->route('produits.etapes.index', $targetProduit)
            ->with('status', 'Étape ajoutée avec succès.');
    }

    /**
     * Affiche le formulaire de modification d'une étape existante.
     */
    public function edit(Request $request, EtapeTracabilite $etape): View
    {
        $etape->load('produit');
        $this->ensureCanManageProduit($request->user(), $etape->produit);

        $produits = $this->accessibleProduits($request->user());

        return view('etapes.edit', [
            'etape' => $etape,
            'produit' => $etape->produit,
            'produits' => $produits,
            'types' => TypeEtape::cases(),
        ]);
    }

    /**
     * Met à jour une étape de traçabilité existante.
     */
    public function update(UpdateEtapeRequest $request, EtapeTracabilite $etape): RedirectResponse
    {
        $etape->load('produit');
        $this->ensureCanManageProduit($request->user(), $etape->produit);

        $data = $request->validated();
        $targetProduit = Produit::query()->findOrFail($data['produit_id']);
        $this->ensureCanManageProduit($request->user(), $targetProduit);

        $etape->update($data);

        return redirect()
            ->route('produits.etapes.index', $targetProduit)
            ->with('status', 'Étape mise à jour avec succès.');
    }

    /**
     * Supprime une étape et réindexe proprement l'ordre des étapes restantes.
     */
    public function destroy(Request $request, EtapeTracabilite $etape): RedirectResponse
    {
        $etape->load('produit');
        $produit = $etape->produit;

        $this->ensureCanManageProduit($request->user(), $produit);

        DB::transaction(function () use ($etape, $produit): void {
            $etape->delete();
            $this->normalizeOrder($produit);
        });

        return redirect()
            ->route('produits.etapes.index', $produit)
            ->with('status', 'Étape supprimée avec succès.');
    }

    /**
     * Déplace une étape d'un cran vers le haut ou vers le bas.
     */
    public function move(Request $request, EtapeTracabilite $etape): RedirectResponse
    {
        $etape->load('produit');
        $produit = $etape->produit;

        $this->ensureCanManageProduit($request->user(), $produit);

        $direction = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ])['direction'];

        DB::transaction(function () use ($etape, $produit, $direction): void {
            $this->normalizeOrder($produit);
            $etape->refresh();

            $targetOrdre = $direction === 'up' ? $etape->ordre - 1 : $etape->ordre + 1;

            $sibling = EtapeTracabilite::query()
                ->where('produit_id', $produit->id)
                ->where('ordre', $targetOrdre)
                ->first();

            if ($sibling) {
                $currentOrdre = $etape->ordre;
                $etape->update(['ordre' => $sibling->ordre]);
                $sibling->update(['ordre' => $currentOrdre]);
            }
        });

        return back()->with('status', 'Ordre des étapes mis à jour.');
    }

    /**
     * Réordonne toutes les étapes d'un produit suite à un glisser-déposer.
     */
    public function reorder(Request $request, Produit $produit): JsonResponse
    {
        $this->ensureCanManageProduit($request->user(), $produit);

        $validated = $request->validate([
            'ordres' => ['required', 'array', 'min:1'],
            'ordres.*' => ['required', 'integer'],
        ]);

        $orderedIds = array_values(array_unique(array_map('intval', $validated['ordres'])));
        $validIds = $produit->etapes()->pluck('id')->all();

        // Vérifie que tous les identifiants appartiennent bien au produit cible.
        if (array_diff($orderedIds, $validIds) !== []) {
            abort(422, 'Certaines étapes ne correspondent pas à ce produit.');
        }

        DB::transaction(function () use ($produit, $orderedIds): void {
            foreach ($orderedIds as $index => $etapeId) {
                EtapeTracabilite::query()
                    ->where('produit_id', $produit->id)
                    ->where('id', $etapeId)
                    ->update(['ordre' => $index + 1]);
            }
        });

        return response()->json([
            'status' => 'ok',
            'message' => 'Ordre des étapes mis à jour.',
        ]);
    }

    /**
     * Récupère les produits accessibles pour l'utilisateur courant.
     */
    private function accessibleProduits(User $user)
    {
        return Produit::query()
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->orderBy('nom')
            ->get(['id', 'nom', 'slug', 'user_id']);
    }

    /**
     * Réindexe séquentiellement l'ordre des étapes d'un produit à partir de 1.
     */
    private function normalizeOrder(Produit $produit): void
    {
        $etapes = $produit->etapes()
            ->orderBy('ordre')
            ->orderBy('id')
            ->get();

        foreach ($etapes as $index => $item) {
            $expected = $index + 1;

            if ($item->ordre !== $expected) {
                $item->update(['ordre' => $expected]);
            }
        }
    }

    /**
     * Vérifie que l'utilisateur a le droit de gérer les étapes du produit donné.
     */
    private function ensureCanManageProduit(?User $user, Produit $produit): void
    {
        if (! $user) {
            abort(403);
        }

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isProducerApproved() && (int) $produit->user_id === (int) $user->id) {
            return;
        }

        abort(403);
    }
}
