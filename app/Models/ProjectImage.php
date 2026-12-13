<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProjectImage extends Model
{
    protected $guarded = [];

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
