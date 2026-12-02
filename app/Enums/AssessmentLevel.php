<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AssessmentLevel: string implements HasLabel
{
    case Mubtadi = 'mubtadi';
    case Mutawassit = 'mutawassit';
    case Mutaqaddim = 'mutaqaddim';

    public function getLabel(): string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::Mubtadi => 'Mubtadi\' (Pemula)',
            self::Mutawassit => 'Mutawassit (Menengah)',
            self::Mutaqaddim => 'Mutaqaddim (Lanjutan)',
        };
    }

    public function arabicLabel(): string
    {
        return match ($this) {
            self::Mubtadi => 'مبتدئ',
            self::Mutawassit => 'متوسط',
            self::Mutaqaddim => 'متقدّم',
        };
    }
}
