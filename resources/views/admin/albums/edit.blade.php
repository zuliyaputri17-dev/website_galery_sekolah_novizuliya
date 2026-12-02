@extends('layouts.admin')

@section('title', 'Kelola Album')
@section('heading', 'Kelola Album')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.albums.index') }}" class="focus-brand inline-flex items-center gap-2 rounded-full text-xs font-medium text-stone-500 transition hover:text-brand-900 dark:text-stone-400 dark:hover:text-brand-200">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6" /></svg>
                Kembali ke kelola album
            </a>

            <a href="{{ route('gallery.show', $album) }}" target="_blank" rel="noopener noreferrer" class="focus-brand inline-flex items-center gap-1.5 rounded-full border border-brand-200 px-3 py-1.5 text-xs font-medium text-stone-600 transition hover:bg-brand-50 dark:border-white/10 dark:text-stone-300 dark:hover:bg-white/5">
                Lihat album di situs
                <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3" /></svg>
            </a>
        </div>

        @include('admin.albums._form')

        <section class="rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800 sm:p-6">
            <div class="flex flex-col gap-1">
                <h2 class="font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Foto dalam album</h2>
                <p class="text-xs text-stone-500 dark:text-stone-400">{{ $album->photos->count() }} foto. Hapus foto yang tidak diinginkan; suka dan komentarnya ikut terhapus.</p>
            </div>

            @if ($album->photos->isEmpty())
                <p class="mt-5 rounded-2xl border border-dashed border-brand-300 p-8 text-center text-sm text-stone-500 dark:border-white/10 dark:text-stone-400">
                    Album ini belum memiliki foto. Gunakan form unggah di atas untuk menambahkan foto.
                </p>
            @else
                <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($album->photos as $photo)
                        <article class="overflow-hidden rounded-2xl border border-brand-200/80 bg-brand-50/50 dark:border-white/10 dark:bg-night-900/50">
                            <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->displayTitle() }}" loading="lazy" class="aspect-[4/3] w-full bg-brand-100 object-cover dark:bg-night-700">

                            <div class="space-y-3 p-3.5">
                                <div class="flex items-center justify-between gap-2 text-[11px] text-stone-500 dark:text-stone-400">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="size-3.5 text-rose-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21s-7.5-4.6-9.6-9A5.6 5.6 0 0 1 12 6.1 5.6 5.6 0 0 1 21.6 12c-2.1 4.4-9.6 9-9.6 9Z" /></svg>
                                        {{ $photo->likes_count }} suka
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.7 8.7 0 0 1-3.8-.9L3 21l1.9-5.6a8.4 8.4 0 1 1 16.1-3.9Z" /></svg>
                                        {{ $photo->comments_count }} komentar
                                    </span>
                                </div>

                                <form method="POST" action="{{ route('admin.albums.photos.destroy', [$album, $photo]) }}" onsubmit="return confirm('Hapus foto ini dari album? Suka dan komentarnya akan hilang.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="focus-brand inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-500/20 dark:text-rose-400 dark:hover:bg-rose-500/10">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15M10 11v6M14 11v6" /></svg>
                                        Hapus Foto
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="rounded-2xl border border-rose-200/80 bg-rose-50/50 p-5 dark:border-rose-500/20 dark:bg-rose-500/5">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-display text-base font-semibold text-rose-800 dark:text-rose-300">Hapus album ini</h2>
                    <p class="mt-1 text-xs leading-relaxed text-rose-700/80 dark:text-rose-300/70">Album, seluruh gambar di penyimpanan, suka, dan komentar terkait akan dihapus permanen.</p>
                </div>

                <form method="POST" action="{{ route('admin.albums.destroy', $album) }}" onsubmit="return confirm('Hapus album &quot;{{ $album->title }}&quot; secara permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="focus-brand inline-flex w-full items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700 sm:w-auto">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15M10 11v6M14 11v6" /></svg>
                        Hapus Album
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection
