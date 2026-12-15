<?php

use App\Http\Controllers\StudioLeadController;
use App\Http\Controllers\StudioPageController;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

Route::redirect('/studio', '/')->name('studio');

Route::get('/studio/{page}', [StudioPageController::class, 'show'])->name('studio.page');

Route::post('/studio/leads', [StudioLeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('studio.leads.store');

Route::get('/sitemap.xml', function () {
    $urls = collect([
        route('home'),
        route('portfolio.index'),
        route('shop.index'),
        route('courses.index'),
        route('posts.index'),
    ]);

    Product::query()->where('is_active', true)->get()->each(
        fn (Product $product) => $urls->push(route('shop.show', $product))
    );

    Project::published()->get()->each(
        fn (Project $project) => $urls->push(route('portfolio.show', $project))
    );

    Post::query()->where('is_published', true)->get()->each(
        fn (Post $post) => $urls->push(route('posts.show', $post))
    );

    $xmlUrls = $urls->unique()->map(function (string $url) {
        return '<url><loc>'.htmlspecialchars($url, ENT_XML1 | ENT_COMPAT, 'UTF-8').'</loc></url>';
    })->implode('');

    return response(
        '<?xml version="1.0" encoding="UTF-8"?>'
        .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$xmlUrls.'</urlset>',
        200,
        ['Content-Type' => 'application/xml; charset=UTF-8']
    );
})->name('sitemap');

Route::get('/robots.txt', function () {
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /admin/',
        'Disallow: /account',
        'Disallow: /login',
        'Disallow: /register',
        'Disallow: /cart',
        'Disallow: /checkout',
        'Disallow: /orders/',
        'Disallow: /download/',
        'Disallow: /invitations',
        'Sitemap: '.route('sitemap'),
        '',
    ];

    return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('robots');
