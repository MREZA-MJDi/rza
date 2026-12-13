<?php

namespace App\Providers;

use App\Contracts\LeadNotifier;
use App\Services\Leads\QueuedLeadNotifier;
use Illuminate\Support\ServiceProvider;

class StudioServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LeadNotifier::class, QueuedLeadNotifier::class);
    }
}
