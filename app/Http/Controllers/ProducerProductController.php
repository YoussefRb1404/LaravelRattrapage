<?php

namespace App\Http\Controllers;

use App\Models\ProductPassport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProducerProductController extends Controller
{
    public function destroy(Request $request, ProductPassport $product): RedirectResponse
    {
        Gate::authorize('manage-product', $product);

        if (! $request->user()->isProducerApproved()) {
            abort(403, 'Votre compte producteur doit être validé avant toute modification.');
        }

        $product->delete();

        return back()->with('status', 'Produit supprimé.');
    }
}
