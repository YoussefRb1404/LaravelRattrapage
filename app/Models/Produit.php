<?php

namespace App\Models;

use App\Enums\LabelProduit;
use Database\Factories\ProduitFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Produit extends Model
{
    use HasFactory, SoftDeletes;

    /** @use HasFactory<ProduitFactory> */
    protected $fillable = [
        'nom',
        'slug',
        'description',
        'categorie',
        'origine',
        'prix',
        'image',
        'label',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'prix' => 'decimal:2',
            'label' => LabelProduit::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Produit $produit): void {
            if (blank($produit->slug)) {
                $produit->slug = Str::slug($produit->nom).'-'.Str::lower(Str::random(6));
            }
        });

        static::updating(function (Produit $produit): void {
            if ($produit->isDirty('nom') && blank($produit->slug)) {
                $produit->slug = Str::slug($produit->nom).'-'.Str::lower(Str::random(6));
            }
        });

        static::deleting(function (Produit $produit): void {
            $produit->etapes()->delete();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function producteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function etapes(): HasMany
    {
        return $this->hasMany(EtapeTracabilite::class, 'produit_id')->orderBy('ordre');
    }

    public function analyseGreenwashing(): HasOne
    {
        return $this->hasOne(AnalyseGreenwashing::class, 'produit_id')->latestOfMany('analyse_le');
    }

    public function getEmpreinteTotaleAttribute(): float
    {
        return (float) $this->etapes()->sum('co2_kg');
    }

    public function getDistanceTotaleAttribute(): float
    {
        return (float) $this->etapes()->sum('distance_km');
    }

    public function scopePublie(Builder $query): Builder
    {
        return $query->where('statut', 'publie');
    }

    public function scopeParLabel(Builder $query, LabelProduit|string|null $label): Builder
    {
        if (! $label) {
            return $query;
        }

        $value = $label instanceof LabelProduit ? $label->value : $label;

        return $query->where('label', $value);
    }

    public function scopeRecherche(Builder $query, ?string $terme): Builder
    {
        $terme = trim((string) $terme);

        if ($terme === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($terme): void {
            $query->where('nom', 'like', "%{$terme}%")
                ->orWhere('description', 'like', "%{$terme}%")
                ->orWhere('origine', 'like', "%{$terme}%");
        });
    }
}
