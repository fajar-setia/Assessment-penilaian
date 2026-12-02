<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum SkillType: string implements HasColor, HasLabel
{
    case Kalam = 'kalam';
    case Kitabah = 'kitabah';

    public function getLabel(): string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::Kalam => 'Maharah Kalam',
            self::Kitabah => 'Maharah Kitabah',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Kalam => 'Latihan berbicara dan pengucapan',
            self::Kitabah => 'Latihan menulis dan imla',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Kalam => 'info',
            self::Kitabah => 'warning',
        };
    }
}
