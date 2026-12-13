<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudioProject extends Model
{
    protected $table = 'studio_projects';

    protected $fillable = ['slug', 'title', 'description', 'url', 'is_published', 'sort'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}
