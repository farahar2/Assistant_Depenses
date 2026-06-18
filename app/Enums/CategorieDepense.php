<?php

namespace App\Enums;

enum CategorieDepense: string
{
    case Alimentaire = 'alimentaire';
    case Boissons    = 'boissons';
    case Hygiene     = 'hygiene';
    case Entretien   = 'entretien';
    case Autre       = 'autre';

    /**
     * Libellé français pour l'affichage utilisateur.
     */
    public function label(): string
    {
        return match($this) {
            self::Alimentaire => 'Alimentaire',
            self::Boissons    => 'Boissons',
            self::Hygiene     => 'Hygiène',
            self::Entretien   => 'Entretien',
            self::Autre       => 'Autre',
        };
    }

    /**
     * Retourne toutes les valeurs sous forme de tableau [value => label].
     * Pratique pour générer un <select> dans le filtre US8.
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->label()])
            ->toArray();
    }
}