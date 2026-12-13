<?php

namespace App\Providers;

use App\Services\Payment\Gateway;
use App\Services\Payment\ManualGateway;
use App\Services\Payment\ZarinpalGateway;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Gateway::class, fn () => config('studio.payment_driver') === 'zarinpal'
            ? new ZarinpalGateway()
            : new ManualGateway());
    }

    public function boot(): void
    {
        // Shared portfolio settings for both the legacy and RZA Casebook layouts.
        View::composer([
            'layouts.portfolio',
            'portfolio.*',
            'layouts.rza',
            'pages.portfolio.*',
        ], fn ($view) => $view->with('S', Setting::map()));
    }
}
