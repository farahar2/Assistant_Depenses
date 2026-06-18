<?php

namespace App\Models;

use App\Enums\CategorieDepense;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Depense extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'recu_id',
        'libelle',
        'quantite',
        'prix_unitaire',
        'categorie',
    ];

    /**
     * Casts Eloquent : typage automatique entre la BDD et PHP.
     */
    protected $casts = [
        'categorie'      => CategorieDepense::class,
        'prix_unitaire'  => 'decimal:2',
        'quantite'       => 'integer',
    ];

    /**
     * Relation : une dépense appartient à un reçu.
     */
    public function recu(): BelongsTo
    {
        return $this->belongsTo(Recu::class);
    }
}