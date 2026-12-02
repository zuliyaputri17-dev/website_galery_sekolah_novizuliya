@extends('layouts.admin')

@section('title', 'Kelola Album')
@section('heading', 'Kelola Album')

@section('content')
    <div class="space-y-6">
        <section class="rounded-2xl border border-brand-200/80 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-night-800 sm:p-5">
            <form method="GET" action="{{ route('admin.albums.index') }}" class="flex flex-col gap-3 lg:flex-row lg:items-end">
                <div class="flex-1">
                    <label for="q" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 dark:text-stone-400">Cari album</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-stone-400">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </span>
                        <input
                            id="q"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            placeholder="Cari judul atau deskripsi album..."
                            class="focus-brand w-full rounded-xl border border-brand-200 bg-brand-50/60 py-2.5 pl-9 pr-3 text-sm text-stone-700 placeholder:text-stone-400 dark:border-white/10 dark:bg-night-900 dark:text-stone-200 dark:placeholder:text-stone-500"
                        >
                    </div>
                </div>

                <div class="w-full lg:w-56">
                    <label for="kategori" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 dark:text-stone-400">Kategori</label>
                    <select
                        id="kategori"
                        name="kategori"
                        class="focus-brand w-full rounded-xl border border-brand-200 bg-brand-50/60 px-3 py-2.5 text-sm text-stone-700 dark:border-white/10 dark:bg-night-900 dark:text-stone-200"
                    >
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected($activeCategory === $category->value)>{{ $category->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="focus-brand inline-flex items-center gap-2 rounded-xl bg-brand-900 px-4 py-2.5 text-sm font-semibold text-brand-50 transition hover:bg-brand-800 dark:bg-brand-400 dark:text-night-950 dark:hover:bg-brand-300">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        Cari
                    </button>

                    @if ($search !== '' || $activeCategory !== '')
                        <a href="{{ route('admin.albums.index') }}" class="focus-brand rounded-xl border border-brand-200 px-3 py-2.5 text-sm font-medium text-stone-600 transition hover:bg-brand-50 dark:border-white/10 dark:text-stone-300 dark:hover:bg-white/5">Reset</a>
                    @endif
                </div>
            </form>
        </section>

        @if ($albums->isEmpty())
            <section class="rounded-2xl border border-dashed border-brand-300 bg-white/60 p-14 text-center dark:border-white/10 dark:bg-white/5">
                <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-brand-100 text-brand-700 dark:bg-brand-400/10 dark:text-brand-300">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 6a2 2 0 0 1 2-2h4l2 2h6a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6Z" />
                    </svg>
                </span>
                <h2 class="mt-4 font-display text-xl font-semibold text-brand-950 dark:text-brand-50">
                    {{ $search !== '' || $activeCategory !== '' ? 'Tidak ada album yang cocok' : 'Belum ada album' }}
                </h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-stone-500 dark:text-stone-400">
                    {{ $search !== '' || $activeCategory !== '' ? 'Coba kata kunci atau kategori lain untuk menemukan album.' : 'Buat album pertama, lalu unggah banyak foto ke dalamnya sekaligus.' }}
                </p>
                <a href="{{ route('admin.albums.create') }}" class="focus-brand mt-6 inline-flex items-center gap-2 rounded-full bg-brand-900 px-5 py-2.5 text-sm font-semibold text-brand-50 transition hover:bg-brand-800 dark:bg-brand-400 dark:text-night-950 dark:hover:bg-brand-300">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    Buat Album
                </a>
            </section>
        @else
            <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3" aria-label="Daftar album galeri">
                @foreach ($albums as $album)
                    @php($cover = $album->coverPhoto())

                    <article class="group overflow-hidden rounded-2xl border border-brand-200/80 bg-white shadow-sm transition hover:shadow-md dark:border-white/10 dark:bg-night-800">
                        <div class="relative">
                            @if ($cover)
                                <img src="{{ $cover->imageUrl() }}" alt="{{ $album->title }}" loading="lazy" class="aspect-[4/3] w-full bg-brand-100 object-cover dark:bg-night-700">
                            @else
                                <span class="grid aspect-[4/3] w-full place-items-center bg-brand-100 text-xs text-stone-400 dark:bg-night-700">Belum ada foto</span>
                            @endif

                            <span class="absolute left-3 top-3 rounded-full border border-white/60 bg-white/90 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-brand-900 backdrop-blur dark:border-white/10 dark:bg-night-900/85 dark:text-brand-200">{{ $album->category->label() }}</span>

                            <span class="absolute bottom-3 right-3 inline-flex items-center gap-1 rounded-full border border-white/60 bg-white/90 px-2.5 py-1 text-[10px] font-semibold text-brand-900 backdrop-blur dark:border-white/10 dark:bg-night-900/85 dark:text-brand-200">
                                <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2.5" /><circle cx="8.5" cy="8.5" r="1.5" /><path d="m21 15-5-5L5 21" /></svg>
                                {{ $album->photos_count }} foto
                            </span>
                        </div>

                        <div class="p-4">
                            <h2 class="line-clamp-1 font-display text-base font-semibold text-brand-950 dark:text-brand-50">{{ $album->title }}</h2>
                            <p class="mt-1 line-clamp-2 min-h-10 text-xs leading-relaxed text-stone-500 dark:text-stone-400">{{ $album->description ?: 'Tanpa deskripsi.' }}</p>

                            <div class="mt-3 flex items-center justify-between border-t border-brand-100 pt-3 text-[11px] text-stone-500 dark:border-white/5 dark:text-stone-400">
                                <span>{{ $album->updated_at->diffForHumans() }}</span>
                                <span class="inline-flex items-center gap-1">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.7 8.7 0 0 1-3.8-.9L3 21l1.9-5.6a8.4 8.4 0 1 1 16.1-3.9Z" /></svg>
                                    {{ $album->photos->sum('comments_count') }} komentar
                                </span>
                            </div>

                            <div class="mt-3 flex items-center gap-2">
                                <a href="{{ route('admin.albums.edit', $album) }}" class="focus-brand inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-brand-200 px-3 py-2 text-xs font-semibold text-brand-900 transition hover:bg-brand-50 dark:border-white/10 dark:text-brand-200 dark:hover:bg-white/5">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 3a2.8 2.8 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" /></svg>
                                    Kelola
                                </a>

                                <a href="{{ route('gallery.show', $album) }}" target="_blank" rel="noopener noreferrer" class="focus-brand inline-flex items-center justify-center rounded-xl border border-brand-200 px-3 py-2 text-xs font-semibold text-stone-600 transition hover:bg-brand-50 dark:border-white/10 dark:text-stone-300 dark:hover:bg-white/5" aria-label="Lihat album {{ $album->title }}">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3" /></svg>
                                </a>

                                <form method="POST" action="{{ route('admin.albums.destroy', $album) }}" onsubmit="return confirm('Hapus album &quot;{{ $album->title }}&quot;? Seluruh foto, suka, dan komentarnya akan dihapus permanen.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="focus-brand inline-flex items-center gap-1.5 rounded-xl border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-500/20 dark:text-rose-400 dark:hover:bg-rose-500/10" aria-label="Hapus {{ $album->title }}">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15M10 11v6M14 11v6" /></svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            <div class="pt-2">
                {{ $albums->links() }}
            </div>
        @endif
    </div>
@endsection
