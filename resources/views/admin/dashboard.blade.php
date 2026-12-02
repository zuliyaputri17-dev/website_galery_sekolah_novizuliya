@extends('layouts.admin')

@section('title', 'Ringkasan Dashboard')
@section('heading', 'Ringkasan')

@section('content')
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-brand-900 px-6 py-7 text-brand-50 shadow-xl shadow-brand-900/10 dark:bg-night-800 dark:shadow-black/30 sm:px-8">
            <div class="pointer-events-none absolute -right-10 -top-16 size-56 rounded-full bg-brand-500/20 blur-3xl"></div>
            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-brand-300">Selamat datang, {{ auth()->user()->name }}</p>
                    <h2 class="mt-2 font-display text-2xl font-semibold sm:text-3xl">Album galeri sekolah hari ini.</h2>
                    <p class="mt-2 text-sm text-brand-200/80">{{ now()->translatedFormat('l, d F Y') }} — kelola album, foto di dalamnya, dan pantau masukan pengunjung.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.albums.create') }}" class="focus-brand inline-flex items-center gap-2 rounded-full bg-brand-50 px-4 py-2.5 text-xs font-semibold text-brand-950 transition hover:bg-white">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Album Baru
                    </a>
                    <a href="{{ route('gallery.index') }}" target="_blank" rel="noopener noreferrer" class="focus-brand inline-flex items-center gap-2 rounded-full border border-white/25 px-4 py-2.5 text-xs font-semibold text-brand-50 transition hover:bg-white/10">
                        Lihat Situs
                    </a>
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik galeri">
            <div class="rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Album</p>
                        <p class="mt-2 font-display text-3xl font-semibold text-brand-950 dark:text-brand-50">{{ number_format($stats['albums'], 0, ',', '.') }}</p>
                    </div>
                    <span class="grid size-10 place-items-center rounded-xl bg-brand-100 text-brand-800 dark:bg-brand-400/10 dark:text-brand-300">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 6a2 2 0 0 1 2-2h4l2 2h6a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6Z" />
                        </svg>
                    </span>
                </div>
                <a href="{{ route('admin.albums.index') }}" class="focus-brand mt-4 inline-flex items-center gap-1 text-xs font-medium text-brand-700 transition hover:gap-2 hover:text-brand-900 dark:text-brand-400 dark:hover:text-brand-200">
                    Kelola album
                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>

            <div class="rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Foto</p>
                        <p class="mt-2 font-display text-3xl font-semibold text-brand-950 dark:text-brand-50">{{ number_format($stats['photos'], 0, ',', '.') }}</p>
                    </div>
                    <span class="grid size-10 place-items-center rounded-xl bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="2.5" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <path d="m21 15-5-5L5 21" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-xs text-stone-400 dark:text-stone-500">Tersebar di seluruh album galeri.</p>
            </div>

            <div class="rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-stone-500 dark:text-stone-400">Total Suka</p>
                        <p class="mt-2 font-display text-3xl font-semibold text-brand-950 dark:text-brand-50">{{ number_format($stats['likes'], 0, ',', '.') }}</p>
                    </div>
                    <span class="grid size-10 place-items-center rounded-xl bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400">
                        <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 21s-7.5-4.6-9.6-9A5.6 5.6 0 0 1 12 6.1 5.6 5.6 0 0 1 21.6 12c-2.1 4.4-9.6 9-9.6 9Z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-xs text-stone-400 dark:text-stone-500">Suka diberikan pada foto, bukan album.</p>
            </div>

            <div class="rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-stone-500 dark:text-stone-400">Komentar</p>
                        <p class="mt-2 font-display text-3xl font-semibold text-brand-950 dark:text-brand-50">{{ number_format($stats['comments'], 0, ',', '.') }}</p>
                    </div>
                    <span class="grid size-10 place-items-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.7 8.7 0 0 1-3.8-.9L3 21l1.9-5.6a8.4 8.4 0 1 1 16.1-3.9Z" />
                        </svg>
                    </span>
                </div>
                <a href="{{ route('admin.comments.index') }}" class="focus-brand mt-4 inline-flex items-center gap-1 text-xs font-medium text-brand-700 transition hover:gap-2 hover:text-brand-900 dark:text-brand-400 dark:hover:text-brand-200">
                    Moderasi komentar
                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
            <section class="overflow-hidden rounded-2xl border border-brand-200/80 bg-white shadow-sm dark:border-white/10 dark:bg-night-800">
                <div class="flex items-center justify-between gap-3 border-b border-brand-100 px-5 py-4 dark:border-white/10">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Album terbaru</h2>
                        <p class="text-xs text-stone-500 dark:text-stone-400">Lima album terakhir beserta isinya.</p>
                    </div>
                    <a href="{{ route('admin.albums.index') }}" class="focus-brand rounded-full border border-brand-200 px-3 py-1.5 text-xs font-semibold text-brand-800 transition hover:bg-brand-50 dark:border-white/10 dark:text-brand-300 dark:hover:bg-white/5">Semua</a>
                </div>

                @if ($latestAlbums->isEmpty())
                    <div class="p-10 text-center">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Belum ada album. Mulai dengan membuat album dan mengunggah banyak foto.</p>
                        <a href="{{ route('admin.albums.create') }}" class="focus-brand mt-4 inline-flex rounded-full bg-brand-900 px-4 py-2 text-xs font-semibold text-brand-50 dark:bg-brand-400 dark:text-night-950">Buat album</a>
                    </div>
                @else
                    <ul class="divide-y divide-brand-100 dark:divide-white/5">
                        @foreach ($latestAlbums as $album)
                            @php($cover = $album->coverPhoto())

                            <li class="flex items-center gap-3 px-5 py-3.5">
                                @if ($cover)
                                    <img src="{{ $cover->imageUrl() }}" alt="{{ $album->title }}" class="size-12 shrink-0 rounded-xl object-cover" loading="lazy">
                                @else
                                    <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand-100 text-[10px] text-stone-400 dark:bg-night-700">Kosong</span>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('admin.albums.edit', $album) }}" class="focus-brand block truncate rounded text-sm font-semibold text-brand-950 transition hover:text-brand-700 dark:text-brand-50 dark:hover:text-brand-200">{{ $album->title }}</a>
                                    <p class="mt-0.5 text-[11px] text-stone-500 dark:text-stone-400">{{ $album->category->label() }} · {{ $album->photos_count }} foto · {{ $album->created_at->diffForHumans() }}</p>
                                </div>

                                <div class="hidden items-center gap-3 text-[11px] text-stone-500 sm:flex dark:text-stone-400">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="size-3.5 text-rose-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 21s-7.5-4.6-9.6-9A5.6 5.6 0 0 1 12 6.1 5.6 5.6 0 0 1 21.6 12c-2.1 4.4-9.6 9-9.6 9Z" />
                                        </svg>
                                        {{ $album->photos->sum('likes_count') }}
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.7 8.7 0 0 1-3.8-.9L3 21l1.9-5.6a8.4 8.4 0 1 1 16.1-3.9Z" />
                                        </svg>
                                        {{ $album->photos->sum('comments_count') }}
                                    </span>
                                </div>

                                <a href="{{ route('admin.albums.edit', $album) }}" class="focus-brand grid size-8 shrink-0 place-items-center rounded-full border border-brand-200 text-stone-500 transition hover:bg-brand-50 hover:text-brand-900 dark:border-white/10 dark:text-stone-400 dark:hover:bg-white/5 dark:hover:text-brand-200" aria-label="Kelola {{ $album->title }}">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M17 3a2.8 2.8 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                    </svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="rounded-2xl border border-brand-200/80 bg-white shadow-sm dark:border-white/10 dark:bg-night-800">
                <div class="flex items-center justify-between gap-3 border-b border-brand-100 px-5 py-4 dark:border-white/10">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Komentar terbaru</h2>
                        <p class="text-xs text-stone-500 dark:text-stone-400">Pantau dan hapus komentar spam.</p>
                    </div>
                    <a href="{{ route('admin.comments.index') }}" class="focus-brand rounded-full border border-brand-200 px-3 py-1.5 text-xs font-semibold text-brand-800 transition hover:bg-brand-50 dark:border-white/10 dark:text-brand-300 dark:hover:bg-white/5">Semua</a>
                </div>

                @if ($latestComments->isEmpty())
                    <p class="p-8 text-center text-sm text-stone-500 dark:text-stone-400">Belum ada komentar dari pengunjung.</p>
                @else
                    <ul class="divide-y divide-brand-100 dark:divide-white/5">
                        @foreach ($latestComments as $comment)
                            <li class="px-5 py-4">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-semibold text-brand-950 dark:text-brand-100">{{ $comment->name }}</span>
                                    <span class="text-[10px] text-stone-400">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-stone-500 dark:text-stone-400">{{ $comment->body }}</p>

                                <div class="mt-2.5 flex items-center justify-between gap-3">
                                    <a href="{{ $comment->photo?->album ? route('admin.albums.edit', $comment->photo->album) : route('admin.comments.index') }}" class="focus-brand truncate rounded text-[11px] font-medium text-brand-700 hover:underline dark:text-brand-400">
                                        {{ $comment->photo?->displayTitle() ?? 'Foto telah dihapus' }}
                                    </a>

                                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="focus-brand inline-flex items-center gap-1 rounded-full px-2 py-1 text-[11px] font-semibold text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
