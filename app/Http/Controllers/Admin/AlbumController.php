<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GalleryCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAlbumPhotosRequest;
use App\Http\Requests\StoreAlbumRequest;
use App\Http\Requests\UpdateAlbumRequest;
use App\Models\Album;
use App\Models\GalleryPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $category = (string) $request->query('kategori');

        $albums = Album::query()
            ->with(['photos' => fn ($query) => $query->withCount(['likes', 'comments'])])
            ->withCount('photos')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(GalleryCategory::tryFrom($category) !== null, function ($query) use ($category): void {
                $query->where('category', $category);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('admin.albums.index', [
            'albums' => $albums,
            'categories' => GalleryCategory::cases(),
            'search' => $search,
            'activeCategory' => $category,
        ]);
    }

    public function create(): View
    {
        return view('admin.albums.create', [
            'categories' => GalleryCategory::cases(),
        ]);
    }

    public function store(StoreAlbumRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $album = DB::transaction(function () use ($request, $validated): Album {
            unset($validated['images']);

            $album = Album::create($validated);
            $this->storeImages($album, $request->file('images', []));

            return $album;
        });

        return redirect()
            ->route('admin.albums.edit', $album)
            ->with('status', 'Album berhasil dibuat. Kamu bisa menambah atau menghapus foto di bawah.');
    }

    public function edit(Album $album): View
    {
        return view('admin.albums.edit', [
            'album' => $album->load(['photos' => fn ($query) => $query->withCount(['likes', 'comments'])]),
            'categories' => GalleryCategory::cases(),
        ]);
    }

    public function update(UpdateAlbumRequest $request, Album $album): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $album, $validated): void {
            unset($validated['images']);

            $album->update($validated);

            $images = $request->file('images', []);

            if ($images !== []) {
                $this->storeImages($album, $images);
            }
        });

        return redirect()
            ->route('admin.albums.edit', $album)
            ->with('status', 'Album berhasil diperbarui.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        $album->delete();

        return redirect()
            ->route('admin.albums.index')
            ->with('status', 'Album beserta seluruh foto, suka, dan komentarnya berhasil dihapus.');
    }

    public function storePhotos(StoreAlbumPhotosRequest $request, Album $album): RedirectResponse
    {
        $this->storeImages($album, $request->file('images', []));

        return redirect()
            ->route('admin.albums.edit', $album)
            ->with('status', 'Foto baru berhasil ditambahkan ke album.');
    }

    public function destroyPhoto(Album $album, GalleryPhoto $photo): RedirectResponse
    {
        abort_unless($photo->album_id === $album->id, 404);

        $photo->delete();

        return redirect()
            ->route('admin.albums.edit', $album)
            ->with('status', 'Foto berhasil dihapus dari album.');
    }

    /**
     * @param  array<int, UploadedFile>  $images
     */
    private function storeImages(Album $album, array $images): void
    {
        $sortOrder = (int) $album->photos()->max('sort_order');

        foreach ($images as $image) {
            $sortOrder++;

            $album->photos()->create([
                'image_path' => $image->store('gallery', 'public'),
                'sort_order' => $sortOrder,
            ]);
        }
    }
}
