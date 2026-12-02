<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\GalleryPhoto;
use App\Models\PhotoComment;
use App\Models\PhotoLike;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'albums' => Album::count(),
                'photos' => GalleryPhoto::count(),
                'likes' => PhotoLike::count(),
                'comments' => PhotoComment::count(),
            ],
            'latestAlbums' => Album::query()
                ->with(['photos' => fn ($query) => $query->withCount(['likes', 'comments'])])
                ->withCount('photos')
                ->latest()
                ->take(5)
                ->get(),
            'latestComments' => PhotoComment::query()
                ->with('photo.album')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
