<?php

use App\Models\Album;
use App\Models\GalleryPhoto;
use App\Models\PhotoComment;
use App\Models\PhotoLike;

it('menampilkan halaman album beserta foto sampul', function () {
    $album = Album::factory()->create([
        'title' => 'Kegiatan Belajar Kelas X',
    ]);

    $photo = GalleryPhoto::factory()->forAlbum($album)->create([
        'caption' => 'Siswa mengikuti pelajaran di kelas',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('SMK TI Dwiguna')
        ->assertSee('Kegiatan Belajar Kelas X')
        ->assertSee($photo->imageUrl());
});

it('menampilkan kontak sekolah yang dapat diklik', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Jl. Raya Citayam, Gg. H. Dul No. 100 (atau No. 32), Bojong Pondok Terong, Kec. Cipayung / Pancoran Mas, Kota Depok, Jawa Barat')
        ->assertSee('021-2276-2733')
        ->assertSee('0812-7066-7483')
        ->assertSee('smk.dwiguna@gmail.com')
        ->assertSee('tel:+622122762733')
        ->assertSee('https://wa.me/6281270667483')
        ->assertSee('mailto:smk.dwiguna@gmail.com')
        ->assertDontSee('akan segera ditambahkan');
});

it('menyembunyikan halaman galeri kosong dengan ajakan ke dashboard', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Belum ada album galeri');
});

it('menampilkan seluruh foto di dalam album', function () {
    $album = Album::factory()->create(['title' => 'Kegiatan Praktikum']);

    $firstPhoto = GalleryPhoto::factory()->forAlbum($album)->create([
        'caption' => 'Praktikum pertama',
        'sort_order' => 1,
    ]);

    $secondPhoto = GalleryPhoto::factory()->forAlbum($album)->create([
        'caption' => 'Praktikum lanjutan',
        'sort_order' => 2,
    ]);

    $this->get(route('gallery.show', $album))
        ->assertOk()
        ->assertSee('Kegiatan Praktikum')
        ->assertSee('Praktikum pertama')
        ->assertSee('Praktikum lanjutan')
        ->assertSee($firstPhoto->imageUrl())
        ->assertSee($secondPhoto->imageUrl());
});

it('tidak menemukan album yang tidak tersedia', function () {
    $this->get('/albums/9999')->assertNotFound();
});

it('mengizinkan pengunjung menyukai foto satu kali saja', function () {
    $photo = GalleryPhoto::factory()->create();
    $headers = ['X-Visitor-Token' => 'visitor-token-1234567890'];

    $this->postJson("/photos/{$photo->id}/like", [], $headers)
        ->assertCreated()
        ->assertJsonPath('liked', true)
        ->assertJsonPath('likes_count', 1);

    $this->postJson("/photos/{$photo->id}/like", [], $headers)
        ->assertOk()
        ->assertJsonPath('liked', true)
        ->assertJsonPath('likes_count', 1)
        ->assertJsonPath('message', 'Kamu sudah menyukai foto ini.');

    expect(PhotoLike::count())->toBe(1);
});

it('mencegah like ganda dari kombinasi ip dan browser yang sama', function () {
    $photo = GalleryPhoto::factory()->create();

    $this->postJson("/photos/{$photo->id}/like", [], ['X-Visitor-Token' => 'first-visitor-token-123'])
        ->assertCreated();

    $this->postJson("/photos/{$photo->id}/like", [], ['X-Visitor-Token' => 'second-visitor-token-456'])
        ->assertOk()
        ->assertJsonPath('likes_count', 1);

    expect(PhotoLike::count())->toBe(1);
});

it('mengirim komentar satu kali per pengunjung untuk setiap foto', function () {
    $photo = GalleryPhoto::factory()->create();
    $headers = ['X-Visitor-Token' => 'commenting-visitor-token-1'];

    $this->postJson("/photos/{$photo->id}/comments", [
        'name' => 'Nadia',
        'body' => 'Kegiatannya menarik dan bermanfaat.',
    ], $headers)
        ->assertCreated()
        ->assertJsonPath('comment.name', 'Nadia')
        ->assertJsonPath('comments_count', 1);

    $this->postJson("/photos/{$photo->id}/comments", [
        'name' => 'Nadia',
        'body' => 'Komentar kedua seharusnya ditolak.',
    ], $headers)
        ->assertStatus(409);

    expect(PhotoComment::count())->toBe(1);
});

it('memvalidasi isi komentar pengunjung', function () {
    $photo = GalleryPhoto::factory()->create();

    $this->postJson("/photos/{$photo->id}/comments", [
        'name' => '',
        'body' => 'x',
    ], ['X-Visitor-Token' => 'short-comment-visitor-12'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'body']);
});

it('membatasi like dan komentar per foto secara terpisah', function () {
    $album = Album::factory()->create();
    $firstPhoto = GalleryPhoto::factory()->forAlbum($album)->create();
    $secondPhoto = GalleryPhoto::factory()->forAlbum($album)->create();
    $headers = ['X-Visitor-Token' => 'same-visitor-token-12345'];

    $this->postJson("/photos/{$firstPhoto->id}/like", [], $headers)->assertCreated();
    $this->postJson("/photos/{$secondPhoto->id}/like", [], $headers)->assertCreated();

    expect(PhotoLike::count())->toBe(2);
});
