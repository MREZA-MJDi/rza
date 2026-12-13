<?php

namespace App\Services\Leads;

use App\Contracts\LeadNotifier;
use App\Jobs\SendStudioLeadNotification;
use App\Models\StudioLead;

class QueuedLeadNotifier implements LeadNotifier
{
    public function notify(StudioLead $lead): void
    {
        SendStudioLeadNotification::dispatch($lead)->afterCommit();
    }
}
