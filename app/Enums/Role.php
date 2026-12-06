<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Producteur = 'producteur';
    case Consommateur = 'consommateur';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrateur',
            self::Producteur => 'Producteur',
            self::Consommateur => 'Consommateur',
        };
    }
}
