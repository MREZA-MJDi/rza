<?php

namespace App\Http\Controllers;

use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Setting;
use App\Models\Technology;
use Illuminate\Support\Str;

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
        $query = Project::where('is_published', true)->with(['category', 'images']);
        $projects = ($cfg['sort_mode'] === 'newest'
            ? $query->latest('id')
            : $query->orderBy('sort')->orderByDesc('id'))->get();

        $payload = [
            'cats' => ProjectCategory::orderBy('sort')->orderBy('id')->pluck('name')->all(),
            'projects' => $projects->map(fn (Project $project) => [
                't' => $project->title,
                'b' => $project->badge ?: ($project->category?->name ?? ''),
                'd' => (string) $project->summary,
                'c' => $project->category?->name,
                'client' => $project->client ?: 'Private',
                'tech' => (string) $project->tech,
                'g' => self::GRADIENTS[$project->id % count(self::GRADIENTS)],
                'img' => $project->coverUrl(),
                'demo' => $project->demo_url ?: '#',
                'src' => $project->source_url ?: '#',
                'page' => route('portfolio.show', $project),
                'gl' => $project->images->map->url()->values()->all(),
                'f' => (bool) $project->is_featured,
            ])->values()->all(),
            'cfg' => [
                'featuredCount' => max(1, (int) $cfg['featured_count']),
                'allFirst' => $cfg['default_view'] === 'all',
                'filter' => (bool) (int) $cfg['enable_filter'],
                'play' => (bool) (int) $cfg['show_play'],
                'viewMode' => $cfg['view_mode'],
            ],
        ];

        $categories = ProjectCategory::query()
            ->withCount(['projects' => fn ($query) => $query->where('is_published', true)])
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->map(fn (ProjectCategory $category) => [
                'name' => $category->name,
                'slug' => Str::slug($category->name),
                'count' => $category->projects_count,
            ]);

        $portfolioProjects = $projects->map(fn (Project $project) => [
            'id' => $project->slug,
            'title' => ['fa' => $project->title, 'en' => $project->title_en ?: 'Project translation pending'],
            'badge' => ['fa' => $project->badge ?: ($project->category?->name ?? 'پروژه'), 'en' => $project->badge_en ?: 'Project'],
            'description' => ['fa' => (string) $project->summary, 'en' => $project->summary_en ?: 'The English project summary is being prepared.'],
            'body' => ['fa' => (string) $project->body, 'en' => $project->body_en ?: 'The English project description is being prepared.'],
            'category' => ['fa' => $project->category?->name ?? 'سایر', 'en' => $project->category?->name_en ?: 'Other'],
            'tech' => $project->techList(),
            'image' => $project->coverUrl(),
            'gallery' => $project->images->map->url()->values()->all(),
            'demo' => $project->demo_url,
            'source' => $project->source_url,
            'featured' => (bool) $project->is_featured,
            'features' => [],
            'challenge' => null,
            'solution' => null,
            'result' => null,
        ])->values();

        return view('pages.portfolio.index', [
            'payload' => $payload,
            'portfolioProjects' => $portfolioProjects,
            'portfolioStats' => [],
            'portfolioTestimonials' => [],
        ]);
    }

    public function show(Project $project)
    {
        abort_unless($project->is_published, 404);

        return redirect()->to(
            route('portfolio.index') . '#/project/' . rawurlencode($project->slug)
        );
    }
}
