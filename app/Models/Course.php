<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasSlug;

    protected $guarded = [];
    protected $casts = ['is_free' => 'boolean', 'is_published' => 'boolean'];

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('sort')->orderBy('id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->orderBy('sort')->orderByDesc('id');
    }

    /** آیا بازدیدکننده به کل دوره دسترسی دارد؟ */
    public function unlocked(): bool
    {
        return $this->is_free
            || ($this->product_id && in_array($this->product_id, session('unlocked_products', []), true));
    }
}
