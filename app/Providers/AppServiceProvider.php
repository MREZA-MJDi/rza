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
        // تنظیمات صفحه‌ی نمونه‌کار برای لیاوت و ویوهای آن
        View::composer(['layouts.portfolio', 'portfolio.*'], fn ($v) => $v->with('S', Setting::map()));
    }
}
