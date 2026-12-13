<?php

namespace App\Http\Controllers;

use App\Models\StudioFaq;
use App\Models\StudioProject;
use App\Models\StudioService;
use Illuminate\Contracts\View\View;

class StudioPageController extends Controller
{
    public function home(): View
    {
        return view('studio', $this->content());
    }

    public function show(string $page): View
    {
        $definition = config("studio_pages.$page") ?? abort(404);

        return view('studio-page', ['page' => $definition, 'slug' => $page] + $this->content());
    }

    private function content(): array
    {
        return [
            'services' => StudioService::orderBy('sort')->get(),
            'projects' => StudioProject::where('is_published', true)->orderBy('sort')->get(),
            'faqs'     => StudioFaq::orderBy('sort')->get(),
        ];
    }
}
