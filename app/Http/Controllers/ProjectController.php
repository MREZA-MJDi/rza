<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        return view('projects.index', ['projects' => Project::published()->paginate(12)]);
    }

    public function show(Project $project)
    {
        abort_unless($project->is_published, 404);

        return view('projects.show', compact('project'));
    }
}
