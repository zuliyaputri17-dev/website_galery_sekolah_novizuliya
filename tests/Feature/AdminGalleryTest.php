<?php

use App\Models\Album;
use App\Models\GalleryPhoto;
use App\Models\PhotoComment;
use App\Models\PhotoLike;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
});

it('menampilkan dashboard dan daftar album admin', function () {
    $album = Album::factory()->create(['title' => 'Fasilitas Sekolah']);
    GalleryPhoto::factory()->forAlbum($album)->create();

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Ringkasan')
        ->assertSee('Fasilitas Sekolah');

    $this->get(route('admin.albums.index'))
        ->assertOk()
        ->assertSee('Fasilitas Sekolah');
});

it('menampilkan form buat dan kelola album', function () {
    $album = Album::factory()->create([
        'title' => 'Kegiatan Ekstrakurikuler',
        'category' => 'ekstrakurikuler',
    ]);

    $this->get(route('admin.albums.create'))
        ->assertOk()
        ->assertSee('Informasi album');

    $this->get(route('admin.albums.edit', $album))
        ->assertOk()
        ->assertSee('Kegiatan Ekstrakurikuler')
        ->assertSee('Foto dalam album');
});

it('menampilkan navigasi halaman saat album lebih dari sembilan', function () {
    Album::factory()->count(12)->create();

    $this->get(route('admin.albums.index'))
        ->assertOk()
        ->assertSee('Navigasi halaman');
});

it('menolak kategori album yang tidak valid', function () {
    $this->post(route('admin.albums.store'), [
        'title' => 'Kategori Salah',
        'category' => 'kategori-palsu',
        'images' => [UploadedFile::fake()->image('foto.jpg')],
    ])->assertSessionHasErrors('category');

    expect(Album::count())->toBe(0);
});

it('membuat album dengan banyak foto sekaligus', function () {
    $this->post(route('admin.albums.store'), [
        'title' => 'Praktikum & Laboratorium',
        'category' => 'praktikum',
        'description' => 'Dokumentasi praktikum siswa.',
        'images' => [
            UploadedFile::fake()->image('praktikum.jpg', 1200, 900),
            UploadedFile::fake()->image('laboratorium.jpg', 1200, 900),
        ],
    ])->assertRedirect();

    $album = Album::firstOrFail();
    $photos = $album->photos()->get();

    expect($album->title)->toBe('Praktikum & Laboratorium')
        ->and($album->category->value)->toBe('praktikum')
        ->and($photos)->toHaveCount(2)
        ->and($photos->pluck('sort_order')->all())->toBe([1, 2]);

    $photos->each(function (GalleryPhoto $photo): void {
        expect($photo->image_path)->toStartWith('gallery/');
        Storage::disk('public')->assertExists($photo->image_path);
    });
});

it('mewajibkan minimal satu foto saat membuat album', function () {
    $this->post(route('admin.albums.store'), [
        'title' => 'Tanpa Foto',
        'category' => 'kegiatan-belajar',
    ])->assertSessionHasErrors('images');

    expect(Album::count())->toBe(0);
});

it('menolak format foto album yang tidak didukung', function () {
    $file = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

    $this->post(route('admin.albums.store'), [
        'title' => 'Format Salah',
        'category' => 'kegiatan-belajar',
        'images' => [$file],
    ])->assertSessionHasErrors('images.0');

    expect(Album::count())->toBe(0);
});

it('menolak foto album yang lebih besar dari lima megabita', function () {
    $file = UploadedFile::fake()->image('besar.jpg')->size(6000);

    $this->post(route('admin.albums.store'), [
        'title' => 'Gambar Besar',
        'category' => 'fasilitas-sekolah',
        'images' => [$file],
    ])->assertSessionHasErrors('images.0');

    expect(Album::count())->toBe(0);
});

it('memperbarui informasi album tanpa menghapus foto lama', function () {
    Storage::disk('public')->put('gallery/tetap.jpg', 'gambar-tetap');

    $album = Album::factory()->create([
        'title' => 'Judul Lama',
        'category' => 'fasilitas-sekolah',
    ]);

    $photo = GalleryPhoto::factory()->forAlbum($album)->create([
        'image_path' => 'gallery/tetap.jpg',
    ]);

    $this->put(route('admin.albums.update', $album), [
        'title' => 'Judul Baru',
        'category' => 'kegiatan-belajar',
        'description' => 'Deskripsi baru.',
    ])->assertRedirect(route('admin.albums.edit', $album));

    $album->refresh();

    expect($album->title)->toBe('Judul Baru')
        ->and($album->category->value)->toBe('kegiatan-belajar')
        ->and($album->photos()->count())->toBe(1)
        ->and($photo->fresh()->image_path)->toBe('gallery/tetap.jpg');

    Storage::disk('public')->assertExists('gallery/tetap.jpg');
});

it('menambahkan foto baru ke album yang sudah ada', function () {
    $album = Album::factory()->create();
    GalleryPhoto::factory()->forAlbum($album)->create(['sort_order' => 1]);

    $this->put(route('admin.albums.update', $album), [
        'title' => $album->title,
        'category' => $album->category->value,
        'images' => [UploadedFile::fake()->image('tambahan.jpg')],
    ])->assertRedirect(route('admin.albums.edit', $album));

    $photos = $album->photos()->get();

    expect($photos)->toHaveCount(2)
        ->and($photos->pluck('sort_order')->all())->toBe([1, 2]);
});

it('menambahkan foto melalui endpoint khusus album', function () {
    $album = Album::factory()->create();

    $this->post(route('admin.albums.photos.store', $album), [
        'images' => [UploadedFile::fake()->image('baru.jpg')],
    ])->assertRedirect(route('admin.albums.edit', $album));

    expect($album->photos()->count())->toBe(1);
});

it('menghapus satu foto dari album beserta berkasnya', function () {
    Storage::disk('public')->put('gallery/hapus.jpg', 'gambar-hapus');

    $album = Album::factory()->create();
    $photo = GalleryPhoto::factory()->forAlbum($album)->create([
        'image_path' => 'gallery/hapus.jpg',
    ]);

    PhotoLike::factory()->create(['gallery_photo_id' => $photo->id]);
    PhotoComment::factory()->create(['gallery_photo_id' => $photo->id]);

    $this->delete(route('admin.albums.photos.destroy', [$album, $photo]))
        ->assertRedirect(route('admin.albums.edit', $album));

    expect(GalleryPhoto::find($photo->id))->toBeNull()
        ->and(PhotoLike::count())->toBe(0)
        ->and(PhotoComment::count())->toBe(0);

    Storage::disk('public')->assertMissing('gallery/hapus.jpg');
});

it('menolak menghapus foto milik album lain', function () {
    $album = Album::factory()->create();
    $otherAlbum = Album::factory()->create();
    $photo = GalleryPhoto::factory()->forAlbum($otherAlbum)->create();

    $this->delete(route('admin.albums.photos.destroy', [$album, $photo]))
        ->assertNotFound();

    expect(GalleryPhoto::find($photo->id))->not->toBeNull();
});

it('menghapus album beserta seluruh foto, suka, dan komentarnya', function () {
    Storage::disk('public')->put('gallery/album-a.jpg', 'gambar-a');
    Storage::disk('public')->put('gallery/album-b.jpg', 'gambar-b');

    $album = Album::factory()->create();

    $firstPhoto = GalleryPhoto::factory()->forAlbum($album)->create([
        'image_path' => 'gallery/album-a.jpg',
    ]);

    $secondPhoto = GalleryPhoto::factory()->forAlbum($album)->create([
        'image_path' => 'gallery/album-b.jpg',
    ]);

    PhotoLike::factory()->create(['gallery_photo_id' => $firstPhoto->id]);
    PhotoComment::factory()->create(['gallery_photo_id' => $secondPhoto->id]);

    $this->delete(route('admin.albums.destroy', $album))
        ->assertRedirect(route('admin.albums.index'));

    expect(Album::find($album->id))->toBeNull()
        ->and(GalleryPhoto::count())->toBe(0)
        ->and(PhotoLike::count())->toBe(0)
        ->and(PhotoComment::count())->toBe(0);

    Storage::disk('public')->assertMissing('gallery/album-a.jpg');
    Storage::disk('public')->assertMissing('gallery/album-b.jpg');
});

it('menghapus komentar spam dari dashboard', function () {
    $photo = GalleryPhoto::factory()->create();
    $comment = PhotoComment::factory()->create(['gallery_photo_id' => $photo->id]);

    $this->get(route('admin.comments.index'))
        ->assertOk()
        ->assertSee($comment->name);

    $this->delete(route('admin.comments.destroy', $comment))
        ->assertRedirect(route('admin.comments.index'));

    expect(PhotoComment::find($comment->id))->toBeNull();
});
