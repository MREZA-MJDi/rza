<?php

namespace App\Services\Leads;

use App\Contracts\LeadNotifier;
use App\Models\StudioLead;
use Illuminate\Support\Facades\Mail;

class MailLeadNotifier implements LeadNotifier
{
    public function notify(StudioLead $lead): void
    {
        $to = config('studio.lead_email');

        if (! $to) {
            return;
        }

        $body = implode("\n", [
            "کسب‌وکار: {$lead->brand}",
            "راه ارتباطی: {$lead->contact}",
            "خدمت: {$lead->service->label()}",
            "مقیاس: {$lead->scope->label()}",
            '',
            (string) $lead->brief,
        ]);

        Mail::raw($body, fn ($message) => $message->to($to)->subject("درخواست جدید #{$lead->id}"));
    }
}
