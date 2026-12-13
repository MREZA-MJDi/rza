<?php

namespace App\Jobs;

use App\Models\StudioLead;
use App\Services\Leads\MailLeadNotifier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendStudioLeadNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public StudioLead $lead) {}

    public function handle(MailLeadNotifier $mail): void
    {
        $mail->notify($this->lead);
    }
}
