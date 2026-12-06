<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPassport extends Model
{
    protected $fillable = [
        'user_id',
        'slug',
        'code',
        'name',
        'category',
        'producer',
        'region',
        'distance_km',
        'carbon_kg',
        'carbon_unit',
        'score_letter',
        'score_numeric',
        'agrement',
        'audit_year',
        'audit_org',
        'certifications',
        'parcel_coords',
        'harvest_date',
        'producer_share_percent',
        'vague_claim_contrast',
        'carbon_breakdown',
        'journey',
    ];

    protected function casts(): array
    {
        return [
            'distance_km' => 'integer',
            'carbon_kg' => 'float',
            'score_numeric' => 'integer',
            'audit_year' => 'integer',
            'producer_share_percent' => 'integer',
            'certifications' => 'array',
            'carbon_breakdown' => 'array',
            'journey' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Format the model to match the frontend ProductPassport TypeScript shape.
     *
     * @return array<string, mixed>
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => $this->slug,
            'code' => $this->code,
            'name' => $this->name,
            'category' => $this->category,
            'producer' => $this->producer,
            'region' => $this->region,
            'distanceKm' => $this->distance_km,
            'carbonKg' => (float) $this->carbon_kg,
            'carbonUnit' => $this->carbon_unit,
            'scoreLetter' => $this->score_letter,
            'scoreNumeric' => $this->score_numeric,
            'agrement' => $this->agrement,
            'auditYear' => $this->audit_year,
            'auditOrg' => $this->audit_org,
            'certifications' => $this->certifications ?? [],
            'parcelCoords' => $this->parcel_coords,
            'harvestDate' => $this->harvest_date,
            'producerSharePercent' => $this->producer_share_percent,
            'vagueClaimContrast' => $this->vague_claim_contrast,
            'carbonBreakdown' => $this->carbon_breakdown ?? [],
            'journey' => $this->journey ?? [],
        ];
    }
}
