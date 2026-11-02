<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function show(Album $album): View
    {
        abort_unless($album->is_published, 404);

        return view('albums.show', ['album' => $album]);
    }
}
