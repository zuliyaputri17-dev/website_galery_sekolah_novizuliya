<?php

use App\Models\User;

it('menampilkan halaman login admin', function () {
    $this->get(route('admin.login'))
        ->assertOk()
        ->assertSee('Masuk ke dashboard')
        ->assertDontSee('Daftar');
});

it('mengalihkan tamu dari dashboard ke halaman login', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});

it('tidak menyediakan pendaftaran publik', function () {
    $this->get('/register')->assertNotFound();
});

it('mengautentikasi admin dengan kredensial yang benar', function () {
    $user = User::factory()->create([
        'email' => config('school.admin_email'),
        'password' => 'password123',
    ]);

    $this->post(route('admin.login.store'), [
        'email' => config('school.admin_email'),
        'password' => 'password123',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('menolak kredensial admin yang salah', function () {
    User::factory()->create(['email' => config('school.admin_email')]);

    $this->from(route('admin.login'))
        ->post(route('admin.login.store'), [
            'email' => config('school.admin_email'),
            'password' => 'kata-sandi-salah',
        ])
        ->assertRedirect(route('admin.login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('mengeluarkan admin dari dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('admin.logout'))
        ->assertRedirect(route('admin.login'));

    $this->assertGuest();
});

it('mengalihkan admin yang sudah masuk dari halaman login', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.login'))
        ->assertRedirect('/admin');
});
