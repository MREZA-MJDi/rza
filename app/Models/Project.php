<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasSlug;

    protected $guarded = [];
    protected $casts = ['is_featured' => 'boolean', 'is_published' => 'boolean'];

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort')->orderByDesc('id');
    }

    public function category()
    {
        return $this->belongsTo(ProjectCategory::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort')->orderBy('id');
    }

    public function coverUrl(): ?string
    {
        return $this->cover ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->cover) : null;
    }

    protected static function booted(): void
    {
        // فایل‌های گالری هنگام حذف پروژه پاک می‌شوند (ردیف‌ها با cascade حذف می‌شوند)
        static::deleting(function (Project $p) {
            foreach ($p->images as $img) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($img->path);
            }
        });
    }

    public function techList(): array
    {
        return array_filter(array_map('trim', explode(',', (string) $this->tech)));
    }
}
