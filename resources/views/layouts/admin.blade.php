<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard Admin') — SMK TI Dwiguna</title>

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
<body>
    <div x-data="{ sidebar: false }" class="min-h-screen lg:flex">
        <div x-show="sidebar" x-cloak class="fixed inset-0 z-40 bg-night-950/60 backdrop-blur-sm lg:hidden" @click="sidebar = false"></div>

        <aside
            x-cloak
            :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-brand-200/80 bg-brand-50 transition-transform duration-300 lg:translate-x-0 dark:border-white/10 dark:bg-night-950"
        >
            <div class="flex items-center justify-between gap-3 px-6 py-5">
                <a href="{{ route('admin.dashboard') }}" class="focus-brand flex items-center gap-3 rounded-xl">
                    @include('layouts._school-logo', [
                        'class' => 'grid size-10 shrink-0 place-items-center overflow-hidden rounded-xl bg-brand-900 font-display text-base font-semibold text-brand-50 dark:bg-brand-400 dark:text-night-950',
                    ])
                    <span class="leading-tight">
                        <span class="block font-display text-base font-semibold text-brand-950 dark:text-brand-50">{{ config('school.name') }}</span>
                        <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-brand-700 dark:text-brand-400">Panel Admin</span>
                    </span>
                </a>

                <button type="button" @click="sidebar = false" class="focus-brand grid size-8 place-items-center rounded-full border border-brand-200 text-stone-500 lg:hidden dark:border-white/10">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-2" aria-label="Navigasi admin">
                <p class="px-3 pb-2 pt-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-400 dark:text-stone-500">Manajemen</p>

                <a
                    href="{{ route('admin.dashboard') }}"
                    @class([
                        'focus-brand flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                        'bg-brand-900 text-brand-50 shadow-sm dark:bg-brand-400 dark:text-night-950' => request()->routeIs('admin.dashboard'),
                        'text-stone-600 hover:bg-brand-100 hover:text-brand-950 dark:text-stone-400 dark:hover:bg-white/5 dark:hover:text-brand-100' => ! request()->routeIs('admin.dashboard'),
                    ])
                >
                    <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>
                    Ringkasan
                </a>

                <a
                    href="{{ route('admin.albums.index') }}"
                    @class([
                        'focus-brand flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                        'bg-brand-900 text-brand-50 shadow-sm dark:bg-brand-400 dark:text-night-950' => request()->routeIs('admin.albums.*'),
                        'text-stone-600 hover:bg-brand-100 hover:text-brand-950 dark:text-stone-400 dark:hover:bg-white/5 dark:hover:text-brand-100' => ! request()->routeIs('admin.albums.*'),
                    ])
                >
                    <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 6a2 2 0 0 1 2-2h4l2 2h6a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6Z" />
                    </svg>
                    Kelola Album
                </a>

                <a
                    href="{{ route('admin.logo.edit') }}"
                    @class([
                        'focus-brand flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                        'bg-brand-900 text-brand-50 shadow-sm dark:bg-brand-400 dark:text-night-950' => request()->routeIs('admin.logo.*'),
                        'text-stone-600 hover:bg-brand-100 hover:text-brand-950 dark:text-stone-400 dark:hover:bg-white/5 dark:hover:text-brand-100' => ! request()->routeIs('admin.logo.*'),
                    ])
                >
                    <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="3" />
                        <circle cx="8.5" cy="8.5" r="1.5" />
                        <path d="m21 15-5-5L5 21" />
                    </svg>
                    Logo Sekolah
                </a>

                <a
                    href="{{ route('admin.comments.index') }}"
                    @class([
                        'focus-brand flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                        'bg-brand-900 text-brand-50 shadow-sm dark:bg-brand-400 dark:text-night-950' => request()->routeIs('admin.comments.*'),
                        'text-stone-600 hover:bg-brand-100 hover:text-brand-950 dark:text-stone-400 dark:hover:bg-white/5 dark:hover:text-brand-100' => ! request()->routeIs('admin.comments.*'),
                    ])
                >
                    <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.7 8.7 0 0 1-3.8-.9L3 21l1.9-5.6a8.4 8.4 0 1 1 16.1-3.9Z" />
                    </svg>
                    Komentar Pengunjung
                </a>

                <p class="px-3 pb-2 pt-6 text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-400 dark:text-stone-500">Lainnya</p>

                <a href="{{ route('gallery.index') }}" target="_blank" rel="noopener noreferrer" class="focus-brand flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-stone-600 transition hover:bg-brand-100 hover:text-brand-950 dark:text-stone-400 dark:hover:bg-white/5 dark:hover:text-brand-100">
                    <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                        <path d="M15 3h6v6M10 14 21 3" />
                    </svg>
                    Lihat Situs Publik
                </a>

                <button type="button" onclick="window.toggleDwigunaTheme()" class="focus-brand flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-stone-600 transition hover:bg-brand-100 hover:text-brand-950 dark:text-stone-400 dark:hover:bg-white/5 dark:hover:text-brand-100">
                    <svg class="size-4.5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                    </svg>
                    <svg class="hidden size-4.5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
                    </svg>
                    Ganti Tema
                </button>
            </nav>

            <div class="border-t border-brand-200/80 p-3 dark:border-white/10">
                <div class="rounded-2xl bg-white p-3 shadow-sm dark:bg-night-800">
                    <div class="flex items-center gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-200 text-sm font-semibold text-brand-900 dark:bg-brand-400/15 dark:text-brand-300">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-brand-950 dark:text-brand-100">{{ auth()->user()->name }}</p>
                            <p class="truncate text-[11px] text-stone-500 dark:text-stone-400">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="focus-brand flex w-full items-center justify-center gap-2 rounded-xl border border-brand-200 px-3 py-2 text-xs font-semibold text-stone-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 dark:border-white/10 dark:text-stone-400 dark:hover:border-rose-500/20 dark:hover:bg-rose-500/10 dark:hover:text-rose-300">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col lg:pl-72">
            <header class="sticky top-0 z-30 flex items-center justify-between gap-3 border-b border-brand-200/80 bg-brand-50/85 px-4 py-3 backdrop-blur-xl dark:border-white/10 dark:bg-night-900/85 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebar = true" class="focus-brand grid size-9 place-items-center rounded-full border border-brand-200 text-stone-600 lg:hidden dark:border-white/10 dark:text-stone-300">
                        <svg class="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-brand-700 dark:text-brand-400">Dashboard</p>
                        <h1 class="font-display text-lg font-semibold leading-tight text-brand-950 dark:text-brand-50">@yield('heading', 'Ringkasan')</h1>
                    </div>
                </div>

                <a href="{{ route('admin.albums.create') }}" class="focus-brand inline-flex items-center gap-2 rounded-full bg-brand-900 px-4 py-2.5 text-xs font-semibold text-brand-50 transition hover:bg-brand-800 dark:bg-brand-400 dark:text-night-950 dark:hover:bg-brand-300">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span class="hidden sm:inline">Buat Album</span>
                </a>
            </header>

            <main class="flex-1 px-4 py-7 sm:px-6 lg:px-8">
                @if (session('status'))
                    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m20 6-11 11-5-5" />
                        </svg>
                        <p>{{ session('status') }}</p>
                    </div>
                @endif

                @if ($errors->any() && ! request()->routeIs('admin.albums.*'))
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                        <p class="font-semibold">Terjadi kesalahan:</p>
                        <ul class="mt-1 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-brand-200/80 px-4 py-4 text-center text-[11px] text-stone-400 dark:border-white/10 sm:px-6 lg:px-8">
                &copy; {{ date('Y') }} {{ config('school.name') }} — Panel administrasi galeri sekolah.
            </footer>
        </div>
    </div>
</body>
</html>
