<?php

namespace App\Contracts;

use App\Models\StudioLead;

interface LeadNotifier
{
    public function notify(StudioLead $lead): void;
}
