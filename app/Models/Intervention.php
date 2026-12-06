<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Intervention extends Model
{
    protected $fillable = [
        'reference',
        'titre',
        'description',
        'priorite',
        'statut',
        'date_intervention',
        'date_limite',
        'user_id',
        'technicien_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function technicien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technicien_id');
    }

    public function historiques(): HasMany
    {
        return $this->hasMany(InterventionHistorique::class);
    }

    protected function casts(): array
    {
        return [
            'date_intervention' => 'date',
            'date_limite' => 'date',
        ];
    }
}
