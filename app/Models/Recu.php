<?php

namespace App\Models;

use App\Enums\StatutRecu;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recu extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'texte_brut',
        'statut',
        'payload_brut',
        'total_estime',
        'devise',
    ];

    /**
     * Casts Eloquent
     */
    protected $casts = [
        'statut'        => StatutRecu::class,
        'payload_brut'  => 'array',
        'total_estime'  => 'decimal:2',
    ];

    /**
     * Relation : un reçu appartient à un utilisateur.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : un reçu a plusieurs dépenses.
     */
    public function depenses(): HasMany
    {
        return $this->hasMany(Depense::class);
    }
}