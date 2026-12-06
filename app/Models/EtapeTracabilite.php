<?php

namespace App\Models;

use App\Enums\TypeEtape;
use Database\Factories\EtapeTracabiliteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EtapeTracabilite extends Model
{
    use HasFactory;

    /** @use HasFactory<EtapeTracabiliteFactory> */
    protected $table = 'etapes_tracabilite';

    protected $fillable = [
        'produit_id',
        'ordre',
        'type',
        'lieu',
        'latitude',
        'longitude',
        'date_etape',
        'acteur',
        'description',
        'distance_km',
        'co2_kg',
    ];

    protected function casts(): array
    {
        return [
            'date_etape' => 'date',
            'type' => TypeEtape::class,
            'distance_km' => 'decimal:2',
            'co2_kg' => 'decimal:2',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }
}
