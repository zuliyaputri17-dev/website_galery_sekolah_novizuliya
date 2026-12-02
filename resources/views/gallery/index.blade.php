@extends('layouts.public')

@section('title', 'SMK TI Dwiguna — Galeri Album Kegiatan Sekolah')

@php
    $heroAlbum = $albums->first();
    $heroPhoto = $heroAlbum?->coverPhoto();
    $secondaryAlbum = $albums->get(1) ?? $heroAlbum;
    $secondaryPhoto = $secondaryAlbum?->coverPhoto();
    $tertiaryAlbum = $albums->get(2) ?? $secondaryAlbum;
    $tertiaryPhoto = $tertiaryAlbum?->coverPhoto();
@endphp

@section('content')
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute inset-0 bg-gradient-to-b from-brand-100 via-brand-50 to-brand-50 dark:from-night-950 dark:via-night-900 dark:to-night-900"></div>
            <div class="absolute -left-24 top-10 size-72 rounded-full bg-brand-300/40 blur-3xl dark:bg-brand-900/20"></div>
            <div class="absolute -right-20 top-32 size-80 rounded-full bg-brand-200/60 blur-3xl dark:bg-brand-800/10"></div>
        </div>

        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-16 pt-12 sm:px-6 lg:grid-cols-[1.02fr_0.98fr] lg:gap-16 lg:px-8 lg:pb-24 lg:pt-20">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-300/80 bg-white/70 px-3.5 py-1.5 text-[11px] font-semibold uppercase tracking-[0.2em] text-brand-800 backdrop-blur dark:border-white/10 dark:bg-white/5 dark:text-brand-300">
                    <span class="size-1.5 rounded-full bg-brand-600 dark:bg-brand-400"></span>
                    Galeri Resmi SMK TI Dwiguna
                </span>

                <h1 class="mt-6 font-display text-4xl font-semibold leading-[1.08] tracking-tight text-brand-950 sm:text-5xl lg:text-[3.5rem] dark:text-brand-50">
                    Setiap album, <span class="italic text-brand-700 dark:text-brand-300">satu cerita sekolah.</span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-stone-600 dark:text-stone-400">
                    Jelajahi dokumentasi SMK TI Dwiguna melalui album foto — dari kegiatan belajar dan praktikum, hingga ekstrakurikuler dan fasilitas sekolah.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#galeri" class="focus-brand inline-flex items-center gap-2 rounded-full bg-brand-900 px-6 py-3 text-sm font-semibold text-brand-50 shadow-lg shadow-brand-900/20 transition hover:bg-brand-800 dark:bg-brand-400 dark:text-night-950 dark:shadow-none dark:hover:bg-brand-300">
                        Jelajahi Album
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    <a href="{{ config('school.whatsapp_link') }}" target="_blank" rel="noopener noreferrer" class="focus-brand inline-flex items-center gap-2 rounded-full border border-brand-300 bg-white/60 px-6 py-3 text-sm font-semibold text-brand-900 transition hover:border-brand-400 hover:bg-white dark:border-white/15 dark:bg-white/5 dark:text-brand-100 dark:hover:bg-white/10">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9.5 9.5 0 0 1-3.2-.6L3 21l1.8-5A8.4 8.4 0 0 1 12 3.1a8.4 8.4 0 0 1 9 8.4Z" />
                            <path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01" />
                        </svg>
                        Chat WhatsApp
                    </a>
                </div>

                <dl class="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-brand-200/80 pt-6 dark:border-white/10">
                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-[0.16em] text-stone-500 dark:text-stone-500">Album</dt>
                        <dd class="mt-1 font-display text-2xl font-semibold text-brand-950 dark:text-brand-50">{{ $totalAlbums }}<span class="ml-1 text-sm font-normal text-stone-500">koleksi</span></dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-[0.16em] text-stone-500 dark:text-stone-500">Foto</dt>
                        <dd class="mt-1 font-display text-2xl font-semibold text-brand-950 dark:text-brand-50">{{ $totalPhotos }}<span class="ml-1 text-sm font-normal text-stone-500">gambar</span></dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-medium uppercase tracking-[0.16em] text-stone-500 dark:text-stone-500">Komentar</dt>
                        <dd class="mt-1 font-display text-2xl font-semibold text-brand-950 dark:text-brand-50">{{ number_format($totalComments, 0, ',', '.') }}<span class="ml-1 text-sm font-normal text-stone-500">masukan</span></dd>
                    </div>
                </dl>
            </div>

            <div class="relative mx-auto w-full max-w-xl lg:max-w-none">
                <div class="absolute -inset-3 -z-10 rounded-[2.5rem] border border-brand-300/60 bg-white/30 backdrop-blur-sm dark:border-white/10 dark:bg-white/5"></div>

                @if ($heroPhoto && $heroAlbum)
                    <a href="{{ route('gallery.show', $heroAlbum) }}" class="focus-brand group block overflow-hidden rounded-[2rem] bg-brand-200 shadow-2xl shadow-brand-900/20 dark:bg-night-700 dark:shadow-black/40" aria-label="Buka album {{ $heroAlbum->title }}">
                        <img
                            src="{{ $heroPhoto->imageUrl() }}"
                            alt="{{ $heroAlbum->title }}"
                            class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-[1.03]"
                            fetchpriority="high"
                        >
                    </a>

                    @if ($tertiaryPhoto && $tertiaryAlbum)
                        <a href="{{ route('gallery.show', $tertiaryAlbum) }}" class="focus-brand absolute -bottom-8 -left-4 hidden w-56 overflow-hidden rounded-2xl border-4 border-brand-50 bg-brand-200 shadow-xl transition hover:-translate-y-1 sm:block dark:border-night-900 dark:bg-night-700" aria-label="Buka album {{ $tertiaryAlbum->title }}">
                            <img src="{{ $tertiaryPhoto->imageUrl() }}" alt="{{ $tertiaryAlbum->title }}" class="aspect-[4/3] w-full object-cover">
                        </a>
                    @endif

                    @if ($secondaryAlbum)
                        <a href="{{ route('gallery.show', $secondaryAlbum) }}" class="focus-brand absolute -right-4 top-6 hidden rounded-2xl border border-brand-200 bg-white/90 px-4 py-3 shadow-lg backdrop-blur transition hover:-translate-y-0.5 sm:block dark:border-white/10 dark:bg-night-800/90">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-brand-700 dark:text-brand-400">{{ $secondaryAlbum->category->label() }}</p>
                            <p class="mt-1 max-w-[12rem] font-display text-sm font-semibold leading-snug text-brand-950 dark:text-brand-50">{{ $secondaryAlbum->title }}</p>
                            <div class="mt-2 flex items-center gap-1 text-xs text-stone-500 dark:text-stone-400">
                                <svg class="size-3.5 text-brand-600 dark:text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2.5" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <path d="m21 15-5-5L5 21" />
                                </svg>
                                {{ $secondaryAlbum->photos_count }} foto
                            </div>
                        </a>
                    @endif
                @else
                    <div class="grid aspect-[4/3] place-items-center rounded-[2rem] border border-dashed border-brand-300 bg-white/40 dark:border-white/10 dark:bg-white/5">
                        <p class="text-sm text-stone-500">Galeri segera hadir.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($albums->isEmpty())
        <section class="mx-auto max-w-7xl px-4 pb-24 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-dashed border-brand-300 bg-white/60 p-14 text-center dark:border-white/10 dark:bg-white/5">
                <h2 class="font-display text-2xl font-semibold text-brand-950 dark:text-brand-50">Belum ada album galeri</h2>
                <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">Admin dapat membuat album dan mengunggah banyak foto melalui dashboard.</p>
                <a href="{{ route('admin.login') }}" class="focus-brand mt-6 inline-flex rounded-full bg-brand-900 px-5 py-2.5 text-sm font-semibold text-brand-50 dark:bg-brand-400 dark:text-night-950">Masuk ke Dashboard</a>
            </div>
        </section>
    @else
        <section id="galeri" class="scroll-mt-24 border-t border-brand-200/70 bg-white/40 py-16 dark:border-white/10 dark:bg-white/[0.02] sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700 dark:text-brand-400">Koleksi Album</p>
                        <h2 class="mt-2 font-display text-3xl font-semibold tracking-tight text-brand-950 sm:text-4xl dark:text-brand-50">Album kegiatan SMK TI Dwiguna</h2>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-stone-600 dark:text-stone-400">Pilih album untuk melihat seluruh foto di dalamnya, lalu sukai dan tinggalkan komentar pada masing-masing foto.</p>
                    </div>

                    <p class="inline-flex items-center gap-2 self-start rounded-full border border-brand-200 bg-white/70 px-4 py-2 text-xs font-medium text-stone-500 lg:self-auto dark:border-white/10 dark:bg-white/5 dark:text-stone-400">
                        <span class="size-1.5 rounded-full bg-emerald-500"></span>
                        {{ $totalAlbums }} album · {{ $totalPhotos }} foto
                    </p>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($albums as $album)
                        @php($cover = $album->coverPhoto())

                        <article class="group overflow-hidden rounded-3xl border border-brand-200/80 bg-white shadow-sm shadow-brand-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-900/10 dark:border-white/10 dark:bg-night-800 dark:shadow-black/20">
                            <a href="{{ route('gallery.show', $album) }}" class="focus-brand relative block overflow-hidden bg-brand-100 dark:bg-night-700" aria-label="Buka album {{ $album->title }}">
                                @if ($cover)
                                    <img
                                        src="{{ $cover->imageUrl() }}"
                                        alt="{{ $album->title }}"
                                        loading="lazy"
                                        class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-[1.04]"
                                    >
                                @else
                                    <span class="grid aspect-[4/3] w-full place-items-center text-sm text-stone-400">Belum ada foto</span>
                                @endif

                                <span class="pointer-events-none absolute left-3 top-3 rounded-full border border-white/60 bg-white/85 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-brand-900 backdrop-blur dark:border-white/10 dark:bg-night-900/80 dark:text-brand-200">
                                    {{ $album->category->label() }}
                                </span>

                                <span class="pointer-events-none absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full border border-white/60 bg-white/85 px-3 py-1.5 text-xs font-semibold text-brand-900 shadow-sm backdrop-blur dark:border-white/10 dark:bg-night-900/80 dark:text-brand-100">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="2.5" />
                                        <circle cx="8.5" cy="8.5" r="1.5" />
                                        <path d="m21 15-5-5L5 21" />
                                    </svg>
                                    {{ $album->photos_count }} foto
                                </span>
                            </a>

                            <div class="p-5">
                                <a href="{{ route('gallery.show', $album) }}" class="focus-brand block rounded-lg">
                                    <h3 class="font-display text-lg font-semibold leading-snug text-brand-950 transition group-hover:text-brand-700 dark:text-brand-50 dark:group-hover:text-brand-200">
                                        {{ $album->title }}
                                    </h3>
                                </a>

                                @if ($album->description)
                                    <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-stone-500 dark:text-stone-400">
                                        {{ $album->description }}
                                    </p>
                                @endif

                                <div class="mt-4 flex items-center justify-between border-t border-brand-100 pt-3.5 text-xs text-stone-500 dark:border-white/5 dark:text-stone-400">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 4h16v12H7l-3 3V4Z" />
                                        </svg>
                                        Suka & komentar di tiap foto
                                    </span>

                                    <a href="{{ route('gallery.show', $album) }}" class="focus-brand inline-flex items-center gap-1 rounded-full font-medium text-brand-800 transition hover:gap-2 hover:text-brand-950 dark:text-brand-300 dark:hover:text-brand-100">
                                        Buka album
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14M13 6l6 6-6 6" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="tentang" class="scroll-mt-24 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-start lg:gap-16">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700 dark:text-brand-400">Tentang SMK TI Dwiguna</p>
                    <h2 class="mt-2 font-display text-3xl font-semibold tracking-tight text-brand-950 sm:text-4xl dark:text-brand-50">Membentuk generasi yang siap berkarya.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-stone-600 dark:text-stone-400">
                        Setiap kegiatan di SMK TI Dwiguna dirancang untuk mengasah pengetahuan, keterampilan, dan karakter siswa dalam lingkungan belajar yang mendukung.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <article class="rounded-3xl border border-brand-200/80 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-night-800">
                        <span class="grid size-11 place-items-center rounded-2xl bg-brand-100 text-brand-800 dark:bg-brand-400/10 dark:text-brand-300">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6" />
                            </svg>
                        </span>
                        <h3 class="mt-4 font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Pembelajaran Praktis</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-stone-500 dark:text-stone-400">Belajar langsung melalui praktikum, proyek, dan kegiatan laboratorium.</p>
                    </article>

                    <article class="rounded-3xl border border-brand-200/80 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-night-800">
                        <span class="grid size-11 place-items-center rounded-2xl bg-brand-100 text-brand-800 dark:bg-brand-400/10 dark:text-brand-300">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4.5 8-11a8 8 0 1 0-16 0c0 6.5 8 11 8 11Z" />
                                <circle cx="12" cy="11" r="3" />
                            </svg>
                        </span>
                        <h3 class="mt-4 font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Ekstrakurikuler Aktif</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-stone-500 dark:text-stone-400">Ragai kegiatan siswa untuk mengembangkan minat, bakat, dan kepemimpinan.</p>
                    </article>

                    <article class="rounded-3xl border border-brand-200/80 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-night-800">
                        <span class="grid size-11 place-items-center rounded-2xl bg-brand-100 text-brand-800 dark:bg-brand-400/10 dark:text-brand-300">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4.5 8-11a8 8 0 1 0-16 0c0 6.5 8 11 8 11Z" />
                                <path d="m9 11 2 2 4-4" />
                            </svg>
                        </span>
                        <h3 class="mt-4 font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Lingkungan Mendukung</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-stone-500 dark:text-stone-400">Ruang belajar dan fasilitas sekolah yang nyaman untuk tumbuh bersama.</p>
                    </article>

                    <article class="rounded-3xl border border-brand-200/80 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-night-800">
                        <span class="grid size-11 place-items-center rounded-2xl bg-brand-100 text-brand-800 dark:bg-brand-400/10 dark:text-brand-300">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 21h18M6 21V9l6-4 6 4v12M10 21v-5h4v5" />
                            </svg>
                        </span>
                        <h3 class="mt-4 font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Siap Melangkah</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-stone-500 dark:text-stone-400">Keterampilan dan pengalaman yang dibekalkan untuk dunia kerja maupun pendidikan lanjutan.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" class="scroll-mt-24 pb-16 sm:pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700 dark:text-brand-400">Lokasi</p>
                <h2 class="mt-2 font-display text-3xl font-semibold tracking-tight text-brand-950 sm:text-4xl dark:text-brand-50">Temukan SMK TI Dwiguna.</h2>
            </div>

            <div class="mt-8 overflow-hidden rounded-3xl border border-brand-200/80 bg-white shadow-sm dark:border-white/10 dark:bg-night-800">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.66396707918!2d106.80455807499169!3d-6.43718639355398!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e901c47640f7%3A0x2251ab94bef61b08!2sIT%20Vocational%20High%20School%20Dwiguna!5e0!3m2!1sen!2sid!4v1796193320319!5m2!1sen!2sid"
                    title="Peta lokasi SMK TI Dwiguna"
                    class="block h-80 w-full border-0 sm:h-[26rem]"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                ></iframe>
            </div>
        </div>
    </section>

    <section class="pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[2rem] bg-brand-900 px-6 py-14 text-center shadow-2xl shadow-brand-900/20 dark:bg-night-800 dark:shadow-black/40 sm:px-12">
                <div class="pointer-events-none absolute -left-16 -top-16 size-64 rounded-full bg-brand-500/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -right-10 size-72 rounded-full bg-brand-400/10 blur-3xl"></div>

                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-300">Dokumentasi Kegiatan Sekolah</p>
                <h2 class="mx-auto mt-3 max-w-2xl font-display text-3xl font-semibold leading-tight text-brand-50 sm:text-4xl">Lihat cerita di balik setiap kegiatan sekolah.</h2>
                <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-brand-200/80">Telusuri album foto SMK TI Dwiguna dan sapa pengunjung lain lewat suka serta komentar pada tiap foto.</p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="#galeri" class="focus-brand inline-flex items-center gap-2 rounded-full bg-brand-50 px-6 py-3 text-sm font-semibold text-brand-950 transition hover:bg-white dark:bg-brand-400 dark:text-night-950 dark:hover:bg-brand-300">
                        Jelajahi Album
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                    <a href="mailto:{{ config('school.email') }}" class="focus-brand inline-flex items-center gap-2 rounded-full border border-white/20 px-6 py-3 text-sm font-semibold text-brand-50 transition hover:bg-white/10">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                            <path d="m2 7 10 6 10-6" />
                        </svg>
                        Kirim Email
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection