<?php

namespace App\Enums;

enum TypeEtape: string
{
    case Ferme = 'ferme';
    case Transformation = 'transformation';
    case Transport = 'transport';
    case Distribution = 'distribution';
    case Magasin = 'magasin';

    public function label(): string
    {
        return match ($this) {
            self::Ferme => 'Ferme',
            self::Transformation => 'Transformation',
            self::Transport => 'Transport',
            self::Distribution => 'Distribution',
            self::Magasin => 'Magasin',
        };
    }

    public function icone(): string
    {
        return match ($this) {
            self::Ferme => 'agriculture',
            self::Transformation => 'factory',
            self::Transport => 'local_shipping',
            self::Distribution => 'handshake',
            self::Magasin => 'storefront',
        };
    }
}
