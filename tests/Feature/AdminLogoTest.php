<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

it('mengalihkan tamu dari halaman pengaturan logo ke login', function () {
    $this->get(route('admin.logo.edit'))
        ->assertRedirect(route('admin.login'));

    $this->put(route('admin.logo.update'), [
        'logo' => UploadedFile::fake()->image('logo.png'),
    ])->assertRedirect(route('admin.login'));

    $this->delete(route('admin.logo.destroy'))->assertRedirect(route('admin.login'));
});

it('menampilkan halaman pengaturan logo untuk admin', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('admin.logo.edit'))
        ->assertOk()
        ->assertSee('Logo Sekolah')
        ->assertSee('Unggah logo baru')
        ->assertDontSee('Hapus Logo');
});

it('menyimpan logo unggahan dan menampilkannya di halaman galeri', function () {
    $this->actingAs(User::factory()->create());

    $this->put(route('admin.logo.update'), [
        'logo' => UploadedFile::fake()->image('logo-sekolah.png', 256, 256),
    ])
        ->assertRedirect(route('admin.logo.edit'))
        ->assertSessionHas('status', 'Logo sekolah berhasil diperbarui.');

    Storage::disk('public')->assertExists('logo/school-logo.png');

    $logoUrl = Storage::disk('public')->url('logo/school-logo.png');

    $this->get('/')
        ->assertOk()
        ->assertSee($logoUrl, false)
        ->assertSee('alt="Logo SMK TI Dwiguna"', false);
});

it('mengganti logo lama ketika logo baru diunggah', function () {
    $this->actingAs(User::factory()->create());

    $this->put(route('admin.logo.update'), [
        'logo' => UploadedFile::fake()->image('logo-lama.jpg'),
    ])->assertRedirect(route('admin.logo.edit'));

    Storage::disk('public')->assertExists('logo/school-logo.jpg');

    $this->put(route('admin.logo.update'), [
        'logo' => UploadedFile::fake()->image('logo-baru.png'),
    ])->assertRedirect(route('admin.logo.edit'));

    Storage::disk('public')->assertExists('logo/school-logo.png');
    Storage::disk('public')->assertMissing('logo/school-logo.jpg');
});

it('menolak berkas logo yang bukan gambar', function () {
    $this->actingAs(User::factory()->create());

    $this->put(route('admin.logo.update'), [
        'logo' => UploadedFile::fake()->create('logo.txt', 4, 'text/plain'),
    ])->assertSessionHasErrors('logo');

    Storage::disk('public')->assertMissing('logo/school-logo.png');
    Storage::disk('public')->assertMissing('logo/school-logo.jpg');
    Storage::disk('public')->assertMissing('logo/school-logo.jpeg');
    Storage::disk('public')->assertMissing('logo/school-logo.webp');
});

it('menolak logo yang lebih besar dari dua megabita', function () {
    $this->actingAs(User::factory()->create());

    $this->put(route('admin.logo.update'), [
        'logo' => UploadedFile::fake()->image('logo-besar.png')->size(2049),
    ])->assertSessionHasErrors('logo');

    Storage::disk('public')->assertMissing('logo/school-logo.png');
});

it('menghapus logo unggahan sehingga halaman galeri kembali ke logo cadangan', function () {
    $this->actingAs(User::factory()->create());

    $this->put(route('admin.logo.update'), [
        'logo' => UploadedFile::fake()->image('logo.png'),
    ])->assertRedirect(route('admin.logo.edit'));

    $logoUrl = Storage::disk('public')->url('logo/school-logo.png');

    $this->delete(route('admin.logo.destroy'))
        ->assertRedirect(route('admin.logo.edit'))
        ->assertSessionHas('status', 'Logo unggahan berhasil dihapus.');

    Storage::disk('public')->assertMissing('logo/school-logo.png');

    $this->get('/')
        ->assertOk()
        ->assertDontSee($logoUrl, false);
});
