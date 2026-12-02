<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AssessmentMode: string implements HasColor, HasLabel
{
    case Exam = 'exam';
    case Practice = 'practice';

    public function getLabel(): string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::Exam => 'Mode Ujian',
            self::Practice => 'Mode Latihan',
        };
    }

    public function isExam(): bool
    {
        return $this === self::Exam;
    }

    public function getColor(): string
    {
        return $this === self::Exam ? 'danger' : 'success';
    }
}
