<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\GalleryPhoto;
use App\Models\PhotoComment;
use App\Models\PhotoLike;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $albums = Album::query()
            ->with(['photos' => fn ($query) => $query->withCount(['likes', 'comments'])])
            ->withCount('photos')
            ->latest()
            ->get();

        return view('gallery.index', [
            'albums' => $albums,
            'totalAlbums' => $albums->count(),
            'totalPhotos' => $albums->sum('photos_count'),
            'totalComments' => PhotoComment::count(),
        ]);
    }

    public function show(Album $album): View
    {
        $album->load([
            'photos' => fn ($query) => $query
                ->withCount(['likes', 'comments'])
                ->with(['comments' => fn ($query) => $query->latest()]),
        ]);

        return view('gallery.show', [
            'album' => $album,
            'galleryData' => $album->photos
                ->map(fn (GalleryPhoto $photo): array => $this->photoPayload($photo, $album))
                ->values(),
        ]);
    }

    public function like(Request $request, GalleryPhoto $photo): JsonResponse
    {
        $token = $this->visitorToken($request);

        if ($this->alreadyInteracted($photo, $request, $token, PhotoLike::class)) {
            return response()->json([
                'liked' => true,
                'likes_count' => $photo->likes()->count(),
                'message' => 'Kamu sudah menyukai foto ini.',
            ]);
        }

        try {
            $photo->likes()->create([
                'visitor_token' => $token,
                'ip_address' => $request->ip(),
                'user_agent' => $this->userAgent($request),
            ]);
        } catch (QueryException) {
            return response()->json([
                'liked' => true,
                'likes_count' => $photo->likes()->count(),
                'message' => 'Kamu sudah menyukai foto ini.',
            ]);
        }

        return response()->json([
            'liked' => true,
            'likes_count' => $photo->likes()->count(),
            'message' => 'Terima kasih atas dukunganmu!',
        ], 201);
    }

    public function comment(Request $request, GalleryPhoto $photo): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'body' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $token = $this->visitorToken($request);

        if ($this->alreadyInteracted($photo, $request, $token, PhotoComment::class)) {
            return response()->json([
                'message' => 'Kamu sudah pernah berkomentar di foto ini.',
            ], 409);
        }

        try {
            $comment = $photo->comments()->create([
                'name' => $validated['name'],
                'body' => $validated['body'],
                'visitor_token' => $token,
                'ip_address' => $request->ip(),
                'user_agent' => $this->userAgent($request),
            ]);
        } catch (QueryException) {
            return response()->json([
                'message' => 'Kamu sudah pernah berkomentar di foto ini.',
            ], 409);
        }

        return response()->json([
            'message' => 'Komentar berhasil dikirim. Terima kasih!',
            'comment' => [
                'id' => $comment->id,
                'name' => $comment->name,
                'body' => $comment->body,
                'created_at' => $comment->created_at->diffForHumans(),
            ],
            'comments_count' => $photo->comments()->count(),
        ], 201);
    }

    /**
     * @param  class-string<Model>  $model
     */
    private function alreadyInteracted(GalleryPhoto $photo, Request $request, string $token, string $model): bool
    {
        return $model::query()
            ->where('gallery_photo_id', $photo->id)
            ->where(function (Builder $query) use ($request, $token): void {
                $query->where('visitor_token', $token)
                    ->orWhere(function (Builder $query) use ($request): void {
                        $query->where('ip_address', $request->ip())
                            ->where('user_agent', $this->userAgent($request));
                    });
            })
            ->exists();
    }

    private function visitorToken(Request $request): string
    {
        $token = (string) $request->header('X-Visitor-Token', '');

        if (preg_match('/^[A-Za-z0-9_-]{16,64}$/', $token) !== 1) {
            $token = 'session-'.hash('sha256', $request->session()->getId());
        }

        return substr($token, 0, 64);
    }

    private function userAgent(Request $request): string
    {
        return substr((string) $request->userAgent(), 0, 255);
    }

    /**
     * @return array<string, mixed>
     */
    private function photoPayload(GalleryPhoto $photo, Album $album): array
    {
        return [
            'id' => $photo->id,
            'title' => $photo->caption ?: 'Foto '.$album->title,
            'category_label' => $album->category->label(),
            'description' => $album->description,
            'image_url' => $photo->imageUrl(),
            'likes_count' => $photo->likes_count,
            'comments_count' => $photo->comments_count,
            'comments' => $photo->comments->map(fn ($comment): array => [
                'id' => $comment->id,
                'name' => $comment->name,
                'body' => $comment->body,
                'created_at' => $comment->created_at->diffForHumans(),
            ])->values(),
        ];
    }
}
