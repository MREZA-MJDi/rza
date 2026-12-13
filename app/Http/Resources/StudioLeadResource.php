<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudioLeadResource extends JsonResource
{
    // Public endpoint: expose only the tracking number, never contact data.
    public function toArray(Request $request): array
    {
        return ['reference' => $this->id];
    }
}
