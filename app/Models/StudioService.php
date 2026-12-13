<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudioService extends Model
{
    protected $table = 'studio_services';

    protected $fillable = ['code', 'icon', 'color', 'lead_service', 'title', 'description', 'sort'];
}
