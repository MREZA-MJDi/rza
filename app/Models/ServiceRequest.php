<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    public const STATUSES = ['new' => 'جدید', 'contacted' => 'تماس گرفته شد', 'done' => 'انجام شد', 'rejected' => 'رد شد'];

    protected $guarded = [];
}
