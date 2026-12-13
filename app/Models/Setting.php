<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** تنظیمات کلید-مقدار صفحه‌ی نمونه‌کار. مقدارهای پیش‌فرض از config/portfolio.php می‌آیند. */
class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $guarded = [];

    /** همه‌ی تنظیمات (پیش‌فرض + مقدار ذخیره‌شده) به‌صورت آرایه‌ی key => value */
    public static function map(): array
    {
        $stored = Cache::rememberForever('portfolio.settings', fn () => static::pluck('value', 'key')->all());
        $out = [];
        foreach (static::schema() as $f) {
            $out[$f['key']] = array_key_exists($f['key'], $stored) ? $stored[$f['key']] : (string) ($f['default'] ?? '');
        }

        return $out;
    }

    /** لیست مسطح فیلدهای اسکیما */
    public static function schema(): array
    {
        return collect(config('portfolio.groups'))->flatMap(fn ($g) => $g['fields'])->all();
    }

    public static function put(array $values): void
    {
        foreach ($values as $k => $v) {
            static::updateOrCreate(['key' => $k], ['value' => $v]);
        }
        Cache::forget('portfolio.settings');
    }

    /** خطوط «الف | ب» را به آرایه‌ی [[الف, ب], ...] تبدیل می‌کند. */
    public static function lines(?string $text): array
    {
        return collect(preg_split('/\R/u', (string) $text))
            ->map(fn ($l) => array_map('trim', explode('|', $l, 2)))
            ->filter(fn ($p) => $p[0] !== '')
            ->map(fn ($p) => [$p[0], $p[1] ?? ''])
            ->values()->all();
    }
}
