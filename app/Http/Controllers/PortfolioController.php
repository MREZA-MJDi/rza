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

        $casebookProjects = $projects->map(fn (Project $project) => [
            'slug' => $project->slug,
            'name' => $project->title,
            'type' => $project->badge ?: ($project->category?->name ?? 'Project'),
            'category' => Str::slug($project->category?->name ?? 'other'),
            'summary' => (string) $project->summary,
            'image' => $project->coverUrl(),
            'video' => '',
            'featured' => (bool) $project->is_featured,
            'client' => $project->client ?: 'Private client',
            'year' => optional($project->created_at)->format('Y') ?: date('Y'),
            'live_url' => $project->demo_url,
            'source_url' => $project->source_url,
            'technologies' => $project->techList(),
            'gallery' => $project->images->map->url()->values()->all(),
        ])->values();

        return view('pages.portfolio.index', [
            'payload' => $payload,
            'projects' => $casebookProjects,
            'categories' => $categories,
            'technologies' => Technology::active()->get(),
            'steps' => ProcessStep::orderBy('sort')->orderBy('id')->get(),
        ]);
    }

    public function show(Project $project)
    {
        abort_unless($project->is_published, 404);
        $project->load('category', 'images');

        $gallery = $project->images->map->url()->values()->all();
        $cover = $project->coverUrl();
        if ($cover) {
            array_unshift($gallery, $cover);
        }

        $projectData = [
            'slug' => $project->slug,
            'name' => $project->title,
            'type' => $project->badge ?: ($project->category?->name ?? 'Project'),
            'summary' => (string) $project->summary,
            'body' => (string) $project->body,
            'image' => $cover,
            'video' => '',
            'live_url' => $project->demo_url,
            'source_url' => $project->source_url,
            'technologies' => $project->techList(),
            'features' => [],
            'gallery' => array_values(array_unique($gallery)),
            'challenge' => null,
            'solution' => null,
            'result' => null,
        ];

        return view('pages.portfolio.show', ['project' => $projectData]);
    }
}
