<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasSlug;

    protected $guarded = [];
    protected $casts = ['is_published' => 'boolean', 'published_at' => 'datetime'];

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderByDesc('published_at')->orderByDesc('id');
    }

    protected static function booted(): void
    {
        static::saving(function (Post $p) {
            if ($p->is_published && ! $p->published_at) {
                $p->published_at = now();
            }
        });
    }
}
