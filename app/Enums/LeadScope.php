<?php

namespace App\Enums;

enum LeadScope: int
{
    case Consultation = 0;
    case Small = 1;
    case Medium = 2;
    case Full = 3;

    public function label(): string
    {
        return match ($this) {
            self::Consultation => 'مشاوره و بررسی اولیه',
            self::Small => 'پروژه کوچک',
            self::Medium => 'پروژه متوسط',
            self::Full => 'پروژه کامل یا بلندمدت',
        };
    }
}
