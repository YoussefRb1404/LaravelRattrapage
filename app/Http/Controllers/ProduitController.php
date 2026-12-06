<?php

namespace App\Http\Controllers;

use App\Enums\LabelProduit;
use App\Exceptions\IaIndisponibleException;
use App\Http\Requests\GenererDescriptionRequest;
use App\Http\Requests\StoreProduitRequest;
use App\Http\Requests\UpdateProduitRequest;
use App\Models\Produit;
use App\Services\IaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $produits = Produit::query()
            ->when(Route::currentRouteName() === 'produits.index', fn ($query) => $query->publie())
            ->when(Route::currentRouteName() === 'produits.manage', function ($query): void {
                $user = request()->user();

                if ($user && ! $user->isAdmin()) {
                    $query->where('user_id', $user->id);
                }
            })
            ->with('etapes')
            ->withSum('etapes', 'co2_kg')
            ->recherche($request->string('q')->toString())
            ->when($request->filled('label'), fn ($query) => $query->parLabel($request->string('label')->toString()))
            ->when($request->filled('categorie'), fn ($query) => $query->where('categorie', $request->string('categorie')))
            ->when($request->filled('statut'), fn ($query) => $query->where('statut', $request->string('statut')))
            ->when($request->string('tri')->toString() === 'prix_asc', fn ($query) => $query->orderBy('prix'))
            ->when($request->string('tri')->toString() === 'prix_desc', fn ($query) => $query->orderByDesc('prix'))
            ->when(! in_array($request->string('tri')->toString(), ['prix_asc', 'prix_desc'], true), fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return view('produits.index', [
            'produits' => $produits,
            'labels' => LabelProduit::cases(),
            'categories' => Produit::query()->distinct()->pluck('categorie')->filter()->sort()->values(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('create', Produit::class);

        return view('produits.create', ['labels' => LabelProduit::cases()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProduitRequest $request): RedirectResponse
    {
        $this->authorize('create', Produit::class);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        $produit = $request->user()->produits()->create($data);

        return redirect()->route('produits.show', $produit)
            ->with('status', 'Produit créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit): View
    {
        $this->authorize('view', $produit);

        $produit->load(['user', 'etapes']);

        return view('produits.show', ['produit' => $produit]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit): View
    {
        $this->authorize('update', $produit);

        return view('produits.edit', [
            'produit' => $produit,
            'labels' => LabelProduit::cases(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProduitRequest $request, Produit $produit): RedirectResponse
    {
        $this->authorize('update', $produit);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($produit->image) {
                Storage::disk('public')->delete($produit->image);
            }

            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('produits.show', $produit)
            ->with('status', 'Produit mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit): RedirectResponse
    {
        $this->authorize('delete', $produit);

        $produit->delete();

        return redirect()->route('produits.index')
            ->with('status', 'Produit supprimé.');
    }

    /**
     * Génère une proposition de description produit (60-100 mots) via Gemini sans l'enregistrer.
     */
    public function genererDescription(GenererDescriptionRequest $request, IaService $iaService): JsonResponse
    {
        $data = $request->validated();
        $langueLabel = match ($data['langue']) {
            'en' => 'anglais',
            'ar' => 'arabe',
            default => 'français',
        };

        $systeme = "Tu es un rédacteur agricole pour TraceVerte. Rédige une description honnête, factuelle et sans greenwashing de 60 à 100 mots en {$langueLabel}. Retourne uniquement le texte de la description.";
        $prompt = "Produit : {$data['nom']}\nMots-clés : {$data['mots_cles']}";

        try {
            $description = $iaService->generer($systeme, $prompt, 300);

            return response()->json([
                'description' => $description,
            ]);
        } catch (IaIndisponibleException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 503);
        }
    }
}
