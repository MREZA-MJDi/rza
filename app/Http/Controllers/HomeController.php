<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home', [
            'projects' => Project::published()->take(4)->get(),
            'courses' => Course::published()->take(3)->get(),
            'posts' => Post::published()->take(3)->get(),
            'products' => Product::active()->take(4)->get(),
            'services' => config('studio.services'),
        ]);
    }
}
