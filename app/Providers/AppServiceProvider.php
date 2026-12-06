<?php

namespace App\Providers;

use App\Models\EtapeTracabilite;
use App\Models\Produit;
use App\Models\User;
use App\Observers\EtapeTracabiliteObserver;
use App\Policies\EtapePolicy;
use App\Policies\ProduitPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Produit::class, ProduitPolicy::class);
        Gate::policy(EtapeTracabilite::class, EtapePolicy::class);
        EtapeTracabilite::observe(EtapeTracabiliteObserver::class);
        Blade::if('role', function (string ...$roles): bool {
            /** @var User|null $user */
            $user = Auth::user();

            return $user ? $user->hasRole(...$roles) : false;
        });

        Gate::define('manage-product', function ($user, $product): bool {
            return $user->isAdmin() || (int) $product->user_id === (int) $user->id;
        });

        Gate::define('approve-producer', fn ($user): bool => $user->isAdmin());
        Gate::define('administer-users', fn ($user): bool => $user->isAdmin());
    }
}
