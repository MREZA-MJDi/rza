<?php

use App\Http\Controllers\StudioLeadController;
use App\Http\Controllers\StudioPageController;
use Illuminate\Support\Facades\Route;

Route::get('/studio', [StudioPageController::class, 'home'])->name('studio');

Route::get('/studio/{page}', [StudioPageController::class, 'show'])->name('studio.page');

Route::post('/studio/leads', [StudioLeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('studio.leads.store');

Route::get('/sitemap.xml', function () {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
        .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        .collect(array_keys(config('studio_pages')))
            ->map(fn ($slug) => route('studio.page', $slug))
            ->prepend(route('studio'))
            ->map(fn ($url) => '<url><loc>'.e($url).'</loc></url>')
            ->implode('')
        .'</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
});
