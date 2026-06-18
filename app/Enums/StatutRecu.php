<?php

namespace App\Enums;

enum StatutRecu: string
{
    case Pending = 'pending';
    case Processed = 'processed';
    case Failed = 'failed';

    /**
     * Libellé français pour l'affichage utilisateur.
     */
    public function label(): string
    {
        return match($this) {
            self::Pending   => 'En attente',
            self::Processed => 'Traité',
            self::Failed    => 'Échoué',
        };
    }

    /**
     * Classe CSS / couleur Tailwind pour les badges (bonus UX).
     */
    public function color(): string
    {
        return match($this) {
            self::Pending   => 'bg-yellow-100 text-yellow-800',
            self::Processed => 'bg-green-100 text-green-800',
            self::Failed    => 'bg-red-100 text-red-800',
        };
    }
}