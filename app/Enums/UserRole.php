<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Teacher = 'teacher';
    case Student = 'student';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Teacher => 'Guru',
            self::Student => 'Siswa',
        };
    }

    public function isStaff(): bool
    {
        return in_array($this, [self::Admin, self::Teacher], true);
    }
}
