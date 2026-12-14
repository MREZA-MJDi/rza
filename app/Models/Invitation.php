<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $guarded = [];

    protected $casts = [
        'event_at' => 'datetime',
        'rsvp_deadline' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function responses()
    {
        return $this->hasMany(InvitationResponse::class);
    }

    public function responseCounts(): array
    {
        return [
            'yes' => $this->responses()->where('response', 'yes')->count(),
            'no' => $this->responses()->where('response', 'no')->count(),
            'maybe' => $this->responses()->where('response', 'maybe')->count(),
        ];
    }
}
