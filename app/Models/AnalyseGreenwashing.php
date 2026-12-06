<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalyseGreenwashing extends Model
{
    protected $table = 'analyses_greenwashing';

    protected $fillable = [
        'produit_id',
        'score_risque',
        'niveau',
        'alertes',
        'resume',
        'analyse_le',
    ];

    protected function casts(): array
    {
        return [
            'score_risque' => 'integer',
            'alertes' => 'array',
            'analyse_le' => 'datetime',
        ];
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }
}
