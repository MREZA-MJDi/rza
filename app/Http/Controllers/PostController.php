<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        return view('tricks.index', ['posts' => Post::published()->paginate(12)]);
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published, 404);

        return view('tricks.show', compact('post'));
    }
}
