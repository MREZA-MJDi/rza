<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Project;
use App\Models\StudioFaq;
use App\Models\StudioService;
use Illuminate\Contracts\View\View;

class StudioPageController extends Controller
{
    public function home(): View
    {
        return view('studio-launch', [
            'services' => StudioService::query()->orderBy('sort')->get(),
            'projects' => Project::published()->with('category')->limit(4)->get(),
            'products' => Product::query()->where('is_active', true)->orderBy('sort')->limit(4)->get(),
            'faqs' => StudioFaq::query()->orderBy('sort')->get(),
        ]);
    }

    public function show(string $page)
    {
        abort_unless(array_key_exists($page, config('studio_pages', [])), 404);

        $destination = match ($page) {
            'services' => route('home') . '#services',
            'work' => route('portfolio.index'),
            'store' => route('shop.index'),
            'academy' => route('courses.index'),
            'pulse' => route('posts.index'),
            'cards' => route('home') . '#contact',
            'tools', 'reels' => route('home') . '#services',
            default => route('home'),
        };

        return redirect()->to($destination, 301);
    }
}
