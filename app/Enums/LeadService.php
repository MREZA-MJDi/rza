<?php

namespace App\Enums;

enum LeadService: int
{
    case Software = 0;
    case Maintenance = 1;
    case Video = 2;
    case Branding = 3;
    case Seo = 4;
    case Digital = 5;
    case Training = 6;
    case News = 7;

    public function label(): string
    {
        return match ($this) {
            self::Software => 'توسعه نرم‌افزار و وب‌سایت',
            self::Maintenance => 'رفع باگ، ارتقا و نگهداری',
            self::Video => 'تدوین ویدیو و تولید محتوا',
            self::Branding => 'هویت بصری و طراحی برند',
            self::Seo => 'سئو و رشد ارگانیک',
            self::Digital => 'دعوت‌نامه و محصول دیجیتال',
            self::Training => 'آموزش و منتورینگ',
            self::News => 'پوشش اخبار و ترندها',
        };
    }
}
