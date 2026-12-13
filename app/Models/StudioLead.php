<?php

namespace App\Models;

use App\Enums\LeadScope;
use App\Enums\LeadService;
use Illuminate\Database\Eloquent\Model;

class StudioLead extends Model
{
    protected $fillable = ['brand', 'contact', 'service', 'scope', 'brief'];

    protected function casts(): array
    {
        return ['service' => LeadService::class, 'scope' => LeadScope::class];
    }
}
