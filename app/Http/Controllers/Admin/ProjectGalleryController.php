<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectGalleryController extends Controller
{
    public function edit(Project $project)
    {
        $project->load('images');

        return view('admin.projects.gallery', compact('project'));
    }

    public function store(Request $request, Project $project)
    {
        $request->validate([
            'images' => 'required|array|max:12',
            'images.*' => 'image|max:4096',
        ]);
        $sort = (int) $project->images()->max('sort');
        foreach ($request->file('images') as $file) {
            $project->images()->create(['path' => $file->store("projects/{$project->id}", 'public'), 'sort' => ++$sort]);
        }

        return back()->with('ok', 'تصویرها اضافه شد.');
    }

    public function destroy(ProjectImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('ok', 'تصویر حذف شد.');
    }
}
