<?php

namespace App\Enums;

enum LabelProduit: string
{
    case Aucun = 'aucun';
    case Bio = 'bio';
    case Local = 'local';
    case Equitable = 'equitable';

    public function label(): string
    {
        return match ($this) {
            self::Aucun => 'Sans label',
            self::Bio => 'Bio',
            self::Local => 'Local',
            self::Equitable => 'Équitable',
        };
    }
}
