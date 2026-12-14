<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasSlug;

    public const TYPES = [
        'tool' => 'ابزارهای دیجیتال',
        'giftcard' => 'اشتراک و خدمات دیجیتال',
        'projectpack' => 'وب‌سایت و پروژه آماده',
        'source' => 'سورس‌کد و پروژه نرم‌افزاری',
        'module' => 'ماژول و افزونه',
        'template' => 'قالب و رابط کاربری',
    ];

    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort')->orderByDesc('id');
    }

    public function inStock(): bool
    {
        return $this->stock === null || $this->stock > 0;
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
