<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $guarded = [];
    protected $casts = ['is_preview' => 'boolean'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public static function booted(): void
    {
        static::saving(function (Lesson $l) {
            $base = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($l->slug ?: $l->title)), '-') ?: 'lesson';
            $slug = $base;
            $i = 2;
            while (static::where('course_id', $l->course_id)->where('slug', $slug)->where('id', '!=', $l->id ?? 0)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $l->slug = $slug;
        });
    }
}
