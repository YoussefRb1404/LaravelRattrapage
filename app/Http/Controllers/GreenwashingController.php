<?php

namespace App\Http\Controllers;

use App\Jobs\AnalyserGreenwashingJob;
use App\Models\AnalyseGreenwashing;
use App\Models\Produit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GreenwashingController extends Controller
{
    /**
     * Déclenche une analyse anti-greenwashing pour un produit.
     */
    public function analyser(Produit $produit): RedirectResponse
    {
        $this->authorize('update', $produit);

        AnalyserGreenwashingJob::dispatch($produit);

        return back()->with('status', 'Analyse anti-greenwashing lancée.');
    }

    /**
     * Affiche la liste des analyses anti-greenwashing pour l'administrateur.
     */
    public function adminIndex(Request $request): View
    {
        $niveau = trim((string) $request->query('niveau', ''));

        $analyses = AnalyseGreenwashing::query()
            ->with('produit.user')
            ->when($niveau !== '', fn ($query) => $query->where('niveau', $niveau))
            ->latest('analyse_le')
            ->paginate(15)
            ->withQueryString();

        return view('admin.greenwashing', [
            'analyses' => $analyses,
            'niveauFilter' => $niveau,
        ]);
    }
}
