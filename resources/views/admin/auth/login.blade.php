@extends('layouts.guest')

@section('title', 'Masuk Admin')

@section('content')
    <div class="relative flex min-h-screen items-stretch overflow-hidden bg-brand-50 dark:bg-night-900">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -left-24 top-10 size-80 rounded-full bg-brand-200/70 blur-3xl dark:bg-brand-900/20"></div>
            <div class="absolute -bottom-24 right-1/4 size-96 rounded-full bg-brand-100 blur-3xl dark:bg-brand-800/10"></div>
        </div>

        <aside class="relative hidden w-[46%] flex-col justify-between overflow-hidden bg-brand-900 p-10 text-brand-50 lg:flex dark:bg-night-950">
            <div class="pointer-events-none absolute -right-20 -top-20 size-80 rounded-full bg-brand-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-10 size-72 rounded-full bg-brand-400/10 blur-3xl"></div>

            <a href="{{ route('gallery.index') }}" class="focus-brand relative flex items-center gap-3 rounded-xl">
                @include('layouts._school-logo', [
                    'class' => 'grid size-11 shrink-0 place-items-center overflow-hidden rounded-2xl bg-brand-50 font-display text-lg font-semibold text-brand-950',
                ])
                <span class="leading-tight">
                    <span class="block font-display text-lg font-semibold text-brand-50">{{ config('school.name') }}</span>
                    <span class="block text-[10px] font-medium uppercase tracking-[0.28em] text-brand-300">{{ config('school.tagline') }}</span>
                </span>
            </a>

            <div class="relative max-w-md">
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-300">Panel Administrasi</p>
                <h2 class="mt-3 font-display text-4xl font-semibold leading-tight">Kelola galeri sekolah dengan tenang.</h2>
                <p class="mt-4 text-sm leading-relaxed text-brand-200/75">Unggah foto terbaru, atur kategori, dan pantau komentar pengunjung dari satu tempat.</p>

                <ul class="mt-8 space-y-3 text-sm text-brand-100/85">
                    <li class="flex items-center gap-3">
                        <span class="grid size-6 place-items-center rounded-full bg-white/10">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m20 6-11 11-5-5" />
                            </svg>
                        </span>
                        Unggah foto hingga 5MB dengan pratinjau langsung.
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="grid size-6 place-items-center rounded-full bg-white/10">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m20 6-11 11-5-5" />
                            </svg>
                        </span>
                        Pantau jumlah suka dan komentar setiap foto.
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="grid size-6 place-items-center rounded-full bg-white/10">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m20 6-11 11-5-5" />
                            </svg>
                        </span>
                        Hapus komentar spam dengan satu klik.
                    </li>
                </ul>
            </div>

            <p class="relative text-xs text-brand-300/70">&copy; {{ date('Y') }} {{ config('school.name') }}. Area terbatas untuk admin.</p>
        </aside>

        <main class="relative flex flex-1 items-center justify-center px-4 py-12 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ route('gallery.index') }}" class="focus-brand mb-8 inline-flex items-center gap-3 rounded-xl lg:hidden">
                    @include('layouts._school-logo', [
                        'class' => 'grid size-10 shrink-0 place-items-center overflow-hidden rounded-xl bg-brand-900 font-display text-base font-semibold text-brand-50 dark:bg-brand-400 dark:text-night-950',
                    ])
                    <span class="font-display text-lg font-semibold text-brand-950 dark:text-brand-50">{{ config('school.name') }}</span>
                </a>

                <div class="rounded-3xl border border-brand-200/80 bg-white/80 p-7 shadow-xl shadow-brand-900/5 backdrop-blur-xl sm:p-9 dark:border-white/10 dark:bg-night-800/80 dark:shadow-black/20">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brand-700 dark:text-brand-400">Selamat datang kembali</p>
                    <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-brand-950 dark:text-brand-50">Masuk ke dashboard</h1>
                    <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">Gunakan akun admin yang telah disediakan untuk mengelola galeri.</p>

                    @if (session('status'))
                        <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                            <p class="flex items-start gap-2">
                                <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8v4M12 16h.01" />
                                </svg>
                                <span>{{ $errors->first() }}</span>
                            </p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-7 space-y-5" x-data="{ showPassword: false }">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 dark:text-stone-400">Alamat email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="{{ config('school.admin_email') }}"
                                class="focus-brand w-full rounded-xl border border-brand-200 bg-white px-4 py-3 text-sm text-stone-700 placeholder:text-stone-400 transition focus:border-brand-400 dark:border-white/10 dark:bg-night-900 dark:text-stone-200 dark:placeholder:text-stone-500"
                            >
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 dark:text-stone-400">Kata sandi</label>
                            <div class="relative">
                                <input
                                    id="password"
                                    name="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi"
                                    class="focus-brand w-full rounded-xl border border-brand-200 bg-white px-4 py-3 pr-12 text-sm text-stone-700 placeholder:text-stone-400 transition focus:border-brand-400 dark:border-white/10 dark:bg-night-900 dark:text-stone-200 dark:placeholder:text-stone-500"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = ! showPassword"
                                    class="focus-brand absolute right-2 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-lg text-stone-400 transition hover:bg-brand-100 hover:text-brand-800 dark:hover:bg-white/5 dark:hover:text-brand-200"
                                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                >
                                    <svg x-show="! showPassword" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg x-show="showPassword" x-cloak class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c6.5 0 10 7 10 7a16.8 16.8 0 0 1-2.16 3.19M6.61 6.61A16.7 16.7 0 0 0 2 11s3.5 7 10 7a9.9 9.9 0 0 0 4.24-.94M2 2l20 20" />
                                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-stone-600 dark:text-stone-400">
                            <input type="checkbox" name="remember" value="1" class="size-4 rounded border-brand-300 text-brand-800 focus:ring-brand-500 dark:border-white/20 dark:bg-night-900">
                            Ingat saya di perangkat ini
                        </label>

                        <button
                            type="submit"
                            class="focus-brand inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-900 px-4 py-3 text-sm font-semibold text-brand-50 shadow-lg shadow-brand-900/20 transition hover:bg-brand-800 dark:bg-brand-400 dark:text-night-950 dark:shadow-none dark:hover:bg-brand-300"
                        >
                            Masuk ke Dashboard
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </button>
                    </form>
                </div>

                <div class="mt-6 flex items-center justify-between gap-3 text-xs text-stone-500 dark:text-stone-400">
                    <a href="{{ route('gallery.index') }}" class="focus-brand inline-flex items-center gap-1.5 rounded-full transition hover:text-brand-900 dark:hover:text-brand-200">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5M11 18l-6-6 6-6" />
                        </svg>
                        Kembali ke galeri
                    </a>
                    <span>Tidak ada pendaftaran publik.</span>
                </div>
            </div>
        </main>
    </div>
@endsection
