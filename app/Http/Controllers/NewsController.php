<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function show(NewsPost $post): View
    {
        abort_unless($post->is_published && ($post->published_at === null || $post->published_at->isPast()), 404);

        return view('news.show', [
            'post' => $post,
            'related' => NewsPost::query()->live()->whereKeyNot($post->getKey())->limit(3)->get(),
        ]);
    }
}
