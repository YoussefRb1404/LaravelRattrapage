<?php

namespace App\Http\Controllers;

use App\Models\ProductPassport;
use App\Models\User;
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
        ]);
    }

    public function producer(Request $request): View
    {
        $products = ProductPassport::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('dashboards.producer', [
            'products' => $products,
            'approved' => $request->user()->isProducerApproved(),
        ]);
    }

    public function admin(Request $request): View
    {
        $role = trim((string) $request->query('role', ''));

        $usersQuery = User::query()->latest();

        if ($role !== '') {
            $usersQuery->where('role', $role);
        }

        return view('dashboards.admin', [
            'users' => $usersQuery->paginate(20)->withQueryString(),
            'roleFilter' => $role,
            'producerCount' => User::query()->where('role', 'producteur')->count(),
            'pendingProducerCount' => User::query()->where('role', 'producteur')->where('is_approved', false)->count(),
        ]);
    }
}
