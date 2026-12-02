@extends('layouts.admin')

@section('title', 'Komentar Pengunjung')
@section('heading', 'Komentar Pengunjung')

@section('content')
    <div class="space-y-6">
        <section class="rounded-2xl border border-brand-200/80 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-night-800 sm:p-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <form method="GET" action="{{ route('admin.comments.index') }}" class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label for="q" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 dark:text-stone-400">Cari komentar</label>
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
                                placeholder="Cari nama atau isi komentar..."
                                class="focus-brand w-full rounded-xl border border-brand-200 bg-brand-50/60 py-2.5 pl-9 pr-3 text-sm text-stone-700 placeholder:text-stone-400 dark:border-white/10 dark:bg-night-900 dark:text-stone-200 dark:placeholder:text-stone-500"
                            >
                        </div>
                    </div>

                    <button type="submit" class="focus-brand inline-flex items-center justify-center gap-2 rounded-xl bg-brand-900 px-4 py-2.5 text-sm font-semibold text-brand-50 transition hover:bg-brand-800 dark:bg-brand-400 dark:text-night-950 dark:hover:bg-brand-300">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        Cari
                    </button>

                    @if ($search !== '')
                        <a href="{{ route('admin.comments.index') }}" class="focus-brand inline-flex items-center justify-center rounded-xl border border-brand-200 px-3 py-2.5 text-sm font-medium text-stone-600 transition hover:bg-brand-50 dark:border-white/10 dark:text-stone-300 dark:hover:bg-white/5">Reset</a>
                    @endif
                </form>

                <p class="inline-flex shrink-0 items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3.5 py-2 text-[11px] font-medium text-stone-500 dark:border-white/10 dark:bg-white/5 dark:text-stone-400">
                    <span class="size-1.5 rounded-full bg-brand-500"></span>
                    {{ $comments->total() }} komentar total
                </p>
            </div>
        </section>

        @if ($comments->isEmpty())
            <section class="rounded-2xl border border-dashed border-brand-300 bg-white/60 p-14 text-center dark:border-white/10 dark:bg-white/5">
                <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-brand-100 text-brand-700 dark:bg-brand-400/10 dark:text-brand-300">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.7 8.7 0 0 1-3.8-.9L3 21l1.9-5.6a8.4 8.4 0 1 1 16.1-3.9Z" />
                    </svg>
                </span>
                <h2 class="mt-4 font-display text-xl font-semibold text-brand-950 dark:text-brand-50">
                    {{ $search !== '' ? 'Tidak ada komentar yang cocok' : 'Belum ada komentar' }}
                </h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-stone-500 dark:text-stone-400">
                    {{ $search !== '' ? 'Coba kata kunci lain untuk menemukan komentar pengunjung.' : 'Komentar pengunjung akan muncul di sini untuk dimoderasi.' }}
                </p>
            </section>
        @else
            <section class="grid gap-4 lg:grid-cols-2" aria-label="Daftar komentar pengunjung">
                @foreach ($comments as $comment)
                    <article class="flex flex-col rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-100 text-sm font-semibold text-brand-800 dark:bg-brand-400/10 dark:text-brand-300">
                                    {{ strtoupper(substr($comment->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-brand-950 dark:text-brand-100">{{ $comment->name }}</p>
                                    <p class="text-[11px] text-stone-400">{{ $comment->created_at->translatedFormat('d M Y, H:i') }} · {{ $comment->ip_address ?? 'IP tidak tersedia' }}</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar dari {{ $comment->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="focus-brand inline-flex items-center gap-1.5 rounded-full border border-rose-200 px-3 py-1.5 text-[11px] font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-500/20 dark:text-rose-400 dark:hover:bg-rose-500/10" aria-label="Hapus komentar dari {{ $comment->name }}">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15M10 11v6M14 11v6" /></svg>
                                    Hapus
                                </button>
                            </form>
                        </div>

                        <p class="mt-4 flex-1 text-sm leading-relaxed text-stone-600 dark:text-stone-300">{{ $comment->body }}</p>

                        <div class="mt-4 flex items-center gap-3 rounded-xl border border-brand-100 bg-brand-50/60 p-2.5 dark:border-white/5 dark:bg-white/5">
                            @if ($comment->photo?->album)
                                <img src="{{ $comment->photo->imageUrl() }}" alt="{{ $comment->photo->displayTitle() }}" class="size-10 shrink-0 rounded-lg object-cover" loading="lazy">
                                <div class="min-w-0 flex-1">
                                    <p class="text-[10px] font-medium uppercase tracking-[0.12em] text-stone-400">Pada album</p>
                                    <a href="{{ route('admin.albums.edit', $comment->photo->album) }}" class="focus-brand block truncate rounded text-xs font-semibold text-brand-900 transition hover:text-brand-700 dark:text-brand-200 dark:hover:text-brand-100">{{ $comment->photo->album->title }}</a>
                                    <p class="truncate text-[10px] text-stone-400">{{ $comment->photo->displayTitle() }}</p>
                                </div>
                            @else
                                <p class="text-xs text-stone-400">Foto terkait telah dihapus.</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>

            <div class="pt-2">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
@endsection
