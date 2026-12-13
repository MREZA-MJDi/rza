<?php

namespace App\Services\Leads;

use App\Contracts\LeadNotifier;
use App\Models\StudioLead;
use Throwable;

class StudioLeadService
{
    public function __construct(private readonly LeadNotifier $notifier) {}

    public function create(array $data): StudioLead
    {
        $lead = StudioLead::create($data);

        // The lead is already saved: a mail failure must not fail the request.
        try {
            $this->notifier->notify($lead);
        } catch (Throwable $e) {
            report($e);
        }

        return $lead;
    }
}
