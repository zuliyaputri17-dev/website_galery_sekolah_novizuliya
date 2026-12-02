<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Galeri dokumentasi kegiatan belajar, praktikum, dan fasilitas SMK TI Dwiguna.')">
    <title>@yield('title', 'SMK TI Dwiguna — Galeri Sekolah')</title>

    <script>
        (() => {
            try {
                const stored = localStorage.getItem('dwiguna-theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch {
                // Ignore storage errors.
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden">
    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-brand-200/70 bg-brand-50/85 backdrop-blur-xl transition-colors dark:border-white/10 dark:bg-night-900/85">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8" aria-label="Navigasi utama">
            <a href="{{ route('gallery.index') }}" class="focus-brand group flex items-center gap-3 rounded-xl">
                @include('layouts._school-logo', [
                    'class' => 'grid size-11 shrink-0 place-items-center overflow-hidden rounded-2xl bg-brand-900 font-display text-lg font-semibold text-brand-50 shadow-lg shadow-brand-900/20 transition group-hover:bg-brand-800 dark:bg-brand-400 dark:text-night-950 dark:shadow-none',
                ])
                <span class="leading-tight">
                    <span class="block font-display text-lg font-semibold tracking-tight text-brand-950 dark:text-brand-50">{{ config('school.name') }}</span>
                    <span class="block text-[10px] font-medium uppercase tracking-[0.28em] text-brand-700 dark:text-brand-400">{{ config('school.tagline') }}</span>
                </span>
            </a>

            <div class="hidden items-center gap-1 md:flex">
                <a href="{{ route('gallery.index') }}#galeri" class="focus-brand rounded-full px-4 py-2 text-sm font-medium text-stone-600 transition hover:bg-brand-100 hover:text-brand-950 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-brand-100">Galeri</a>
                <a href="{{ route('gallery.index') }}#tentang" class="focus-brand rounded-full px-4 py-2 text-sm font-medium text-stone-600 transition hover:bg-brand-100 hover:text-brand-950 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-brand-100">Tentang</a>
                <a href="{{ route('gallery.index') }}#kontak" class="focus-brand rounded-full px-4 py-2 text-sm font-medium text-stone-600 transition hover:bg-brand-100 hover:text-brand-950 dark:text-stone-300 dark:hover:bg-white/5 dark:hover:text-brand-100">Kontak</a>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    onclick="window.toggleDwigunaTheme()"
                    class="focus-brand grid size-10 place-items-center rounded-full border border-brand-200 bg-white/70 text-brand-800 transition hover:border-brand-300 hover:bg-white dark:border-white/10 dark:bg-white/5 dark:text-brand-200 dark:hover:bg-white/10"
                    aria-label="Ganti mode siang dan malam"
                >
                    <svg class="size-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                    </svg>
                    <svg class="hidden size-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
                    </svg>
                </button>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="focus-brand hidden items-center gap-2 rounded-full bg-brand-900 px-4 py-2.5 text-sm font-semibold text-brand-50 transition hover:bg-brand-800 sm:inline-flex dark:bg-brand-400 dark:text-night-950 dark:hover:bg-brand-300">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('admin.login') }}" class="focus-brand hidden items-center gap-2 rounded-full border border-brand-300 px-4 py-2.5 text-sm font-semibold text-brand-900 transition hover:border-brand-400 hover:bg-white/70 sm:inline-flex dark:border-white/15 dark:text-brand-200 dark:hover:bg-white/10">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="10" width="16" height="10" rx="2" />
                            <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                        </svg>
                        Admin
                    </a>
                @endauth

                <button
                    type="button"
                    @click="open = ! open"
                    class="focus-brand grid size-10 place-items-center rounded-full border border-brand-200 bg-white/70 text-brand-800 transition hover:bg-white md:hidden dark:border-white/10 dark:bg-white/5 dark:text-brand-200"
                    aria-label="Buka menu navigasi"
                    :aria-expanded="open"
                >
                    <svg x-show="! open" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>
        </nav>

        <div x-show="open" x-cloak x-transition class="border-t border-brand-200/70 bg-brand-50 px-4 pb-5 pt-3 md:hidden dark:border-white/10 dark:bg-night-900">
            <div class="flex flex-col gap-1">
                <a href="{{ route('gallery.index') }}#galeri" @click="open = false" class="focus-brand rounded-xl px-3 py-2.5 text-sm font-medium text-stone-700 hover:bg-brand-100 dark:text-stone-300 dark:hover:bg-white/5">Galeri</a>
                <a href="{{ route('gallery.index') }}#tentang" @click="open = false" class="focus-brand rounded-xl px-3 py-2.5 text-sm font-medium text-stone-700 hover:bg-brand-100 dark:text-stone-300 dark:hover:bg-white/5">Tentang</a>
                <a href="{{ route('gallery.index') }}#kontak" @click="open = false" class="focus-brand rounded-xl px-3 py-2.5 text-sm font-medium text-stone-700 hover:bg-brand-100 dark:text-stone-300 dark:hover:bg-white/5">Kontak</a>
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}" @click="open = false" class="focus-brand mt-2 inline-flex items-center justify-center gap-2 rounded-xl bg-brand-900 px-3 py-2.5 text-sm font-semibold text-brand-50 dark:bg-brand-400 dark:text-night-950">
                    {{ auth()->check() ? 'Buka Dashboard' : 'Masuk Admin' }}
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-brand-200/70 bg-brand-100/60 dark:border-white/10 dark:bg-night-950">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-3 lg:px-8">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    @include('layouts._school-logo', [
                        'class' => 'grid size-10 shrink-0 place-items-center overflow-hidden rounded-xl bg-brand-900 font-display text-base font-semibold text-brand-50 dark:bg-brand-400 dark:text-night-950',
                    ])
                    <span class="font-display text-lg font-semibold text-brand-950 dark:text-brand-50">{{ config('school.name') }}</span>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-stone-600 dark:text-stone-400">
                    Galeri dokumentasi kegiatan belajar, praktikum, ekstrakurikuler, dan fasilitas sekolah dalam satu tempat.
                </p>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-800 dark:text-brand-300">Jelajahi</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-stone-600 dark:text-stone-400">
                    <li><a href="{{ route('gallery.index') }}#galeri" class="focus-brand rounded transition hover:text-brand-900 dark:hover:text-brand-200">Galeri Sekolah</a></li>
                    <li><a href="{{ route('gallery.index') }}#tentang" class="focus-brand rounded transition hover:text-brand-900 dark:hover:text-brand-200">Tentang Kami</a></li>
                    <li><a href="{{ route('gallery.index') }}#kontak" class="focus-brand rounded transition hover:text-brand-900 dark:hover:text-brand-200">Hubungi Sekolah</a></li>
                    <li><a href="{{ route('admin.login') }}" class="focus-brand rounded transition hover:text-brand-900 dark:hover:text-brand-200">Area Admin</a></li>
                </ul>
            </div>

            <div id="kontak">
                <h2 class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-800 dark:text-brand-300">Kontak</h2>
                <ul class="mt-4 space-y-3 text-sm text-stone-600 dark:text-stone-400">
                    <li class="flex gap-3">
                        <svg class="mt-0.5 size-4 shrink-0 text-brand-600 dark:text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <span>{{ config('school.address') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <svg class="mt-0.5 size-4 shrink-0 text-brand-600 dark:text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.4 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z" />
                        </svg>
                        <a href="{{ config('school.phone_link') }}" class="focus-brand rounded transition hover:text-brand-900 dark:hover:text-brand-200">{{ config('school.phone') }}</a>
                    </li>
                    <li class="flex gap-3">
                        <svg class="mt-0.5 size-4 shrink-0 text-brand-600 dark:text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9.5 9.5 0 0 1-3.2-.6L3 21l1.8-5A8.4 8.4 0 0 1 12 3.1a8.4 8.4 0 0 1 9 8.4Z" />
                            <path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01" />
                        </svg>
                        <a href="{{ config('school.whatsapp_link') }}" target="_blank" rel="noopener noreferrer" class="focus-brand rounded transition hover:text-brand-900 dark:hover:text-brand-200">WA {{ config('school.whatsapp') }}</a>
                    </li>
                    <li class="flex gap-3">
                        <svg class="mt-0.5 size-4 shrink-0 text-brand-600 dark:text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                            <path d="m2 7 10 6 10-6" />
                        </svg>
                        <a href="mailto:{{ config('school.email') }}" class="focus-brand rounded transition hover:text-brand-900 dark:hover:text-brand-200">{{ config('school.email') }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-brand-200/70 py-6 dark:border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 text-xs text-stone-500 sm:flex-row sm:px-6 lg:px-8 dark:text-stone-500">
                <p>&copy; {{ date('Y') }} {{ config('school.name') }}. Seluruh hak cipta dilindungi.</p>
                <p>Dokumentasi kegiatan sekolah dalam satu galeri.</p>
            </div>
        </div>
    </footer>
</body>
</html>
