<?php

namespace App\Http\Controllers;

use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Setting;
use App\Models\Technology;

class PortfolioController extends Controller
{
    private const GRADIENTS = [
        'linear-gradient(120deg,#e9e4da,#b9c6d6)', 'linear-gradient(120deg,#d8e2f2,#4d6a96)',
        'linear-gradient(120deg,#6a2a14,#d98a3a)', 'linear-gradient(120deg,#3a3a3a,#8a7a6a)',
        'linear-gradient(120deg,#1a2a4a,#5a8ad0)', 'linear-gradient(120deg,#2a1a4a,#c05ad0)',
        'linear-gradient(120deg,#102a2a,#3ab0a0)', 'linear-gradient(120deg,#3a1010,#e05a3a)',
    ];

    public function index()
    {
        $cfg = Setting::map();
        $q = Project::where('is_published', true)->with(['category', 'images']);
        $projects = ($cfg['sort_mode'] === 'newest' ? $q->latest('id') : $q->orderBy('sort')->orderByDesc('id'))->get();

        $payload = [
            'cats' => ProjectCategory::orderBy('sort')->orderBy('id')->pluck('name')->all(),
            'projects' => $projects->map(fn (Project $p) => [
                't' => $p->title,
                'b' => $p->badge ?: ($p->category?->name ?? ''),
                'd' => (string) $p->summary,
                'c' => $p->category?->name,
                'client' => $p->client ?: 'Private',
                'tech' => (string) $p->tech,
                'g' => self::GRADIENTS[$p->id % count(self::GRADIENTS)],
                'img' => $p->coverUrl(),
                'demo' => $p->demo_url ?: '#',
                'src' => $p->source_url ?: '#',
                'page' => route('portfolio.show', $p),
                'gl' => $p->images->map->url()->values()->all(),
                'f' => (bool) $p->is_featured,
            ])->values()->all(),
            'cfg' => [
                'featuredCount' => max(1, (int) $cfg['featured_count']),
                'allFirst' => $cfg['default_view'] === 'all',
                'filter' => (bool) (int) $cfg['enable_filter'],
                'play' => (bool) (int) $cfg['show_play'],
                'viewMode' => $cfg['view_mode'],
            ],
        ];

        return view('portfolio.index', [
            'payload' => $payload,
            'technologies' => Technology::active()->get(),
            'steps' => ProcessStep::orderBy('sort')->orderBy('id')->get(),
        ]);
    }

    public function show(Project $project)
    {
        abort_unless($project->is_published, 404);
        $project->load('category', 'images');

        return view('portfolio.show', compact('project'));
    }
}
