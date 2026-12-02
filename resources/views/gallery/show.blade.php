@extends('layouts.public')

@section('title', $album->title.' — Galeri Sekolah SMK TI Dwiguna')
@section('meta_description', $album->description ?: 'Album foto '.$album->title.' dari SMK TI Dwiguna.')

@section('content')
    @php($cover = $album->coverPhoto())
    @php($photoCount = $album->photos->count())

    <section class="relative overflow-hidden border-b border-brand-200/70 dark:border-white/10">
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute inset-0 bg-gradient-to-b from-brand-100 via-brand-50 to-brand-50 dark:from-night-950 dark:via-night-900 dark:to-night-900"></div>
            <div class="absolute -left-24 top-10 size-72 rounded-full bg-brand-300/40 blur-3xl dark:bg-brand-900/20"></div>
            <div class="absolute -right-20 top-32 size-80 rounded-full bg-brand-200/60 blur-3xl dark:bg-brand-800/10"></div>
        </div>

        <div class="mx-auto max-w-7xl px-4 pb-12 pt-8 sm:px-6 lg:px-8 lg:pb-16 lg:pt-10">
            <a href="{{ route('gallery.index') }}#galeri" class="focus-brand inline-flex items-center gap-2 rounded-full text-xs font-medium text-stone-500 transition hover:text-brand-900 dark:text-stone-400 dark:hover:text-brand-200">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5M11 18l-6-6 6-6" />
                </svg>
                Kembali ke semua album
            </a>

            <div class="mt-8 grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-end">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-300/80 bg-white/70 px-3.5 py-1.5 text-[11px] font-semibold uppercase tracking-[0.2em] text-brand-800 backdrop-blur dark:border-white/10 dark:bg-white/5 dark:text-brand-300">
                        <span class="size-1.5 rounded-full bg-brand-600 dark:bg-brand-400"></span>
                        {{ $album->category->label() }}
                    </span>

                    <h1 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-950 sm:text-4xl lg:text-5xl dark:text-brand-50">
                        {{ $album->title }}
                    </h1>

                    @if ($album->description)
                        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-stone-600 dark:text-stone-400 sm:text-base">
                            {{ $album->description }}
                        </p>
                    @endif

                    <div class="mt-6 flex flex-wrap items-center gap-2.5 text-xs text-stone-600 dark:text-stone-400">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-white/70 px-3.5 py-2 font-medium dark:border-white/10 dark:bg-white/5">
                            <svg class="size-4 text-brand-600 dark:text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2.5" />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <path d="m21 15-5-5L5 21" />
                            </svg>
                            {{ $photoCount }} foto
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-white/70 px-3.5 py-2 font-medium dark:border-white/10 dark:bg-white/5">
                            <svg class="size-4 text-rose-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 21s-7.5-4.6-9.6-9A5.6 5.6 0 0 1 12 6.1 5.6 5.6 0 0 1 21.6 12c-2.1 4.4-9.6 9-9.6 9Z" />
                            </svg>
                            Suka & komentar di tiap foto
                        </span>
                    </div>
                </div>

                @if ($cover)
                    <a href="#foto-album" class="focus-brand group block overflow-hidden rounded-3xl border border-brand-200/80 bg-brand-200 shadow-xl shadow-brand-900/10 dark:border-white/10 dark:bg-night-700 dark:shadow-black/30">
                        <img src="{{ $cover->imageUrl() }}" alt="{{ $album->title }}" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section id="foto-album" class="scroll-mt-24 py-14 sm:py-16">
        <div
            class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
            x-data="galleryPage({{ Js::from($galleryData) }})"
            @keydown.escape.window="closePhoto()"
        >
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-brand-700 dark:text-brand-400">Isi Album</p>
                    <h2 class="mt-2 font-display text-2xl font-semibold tracking-tight text-brand-950 sm:text-3xl dark:text-brand-50">Foto di dalam album ini</h2>
                </div>
                <p class="text-xs text-stone-500 dark:text-stone-400">Klik foto untuk memperbesar, menyukai, dan berkomentar.</p>
            </div>

            @if ($album->photos->isEmpty())
                <div class="mt-10 rounded-3xl border border-dashed border-brand-300 bg-white/60 p-14 text-center dark:border-white/10 dark:bg-white/5">
                    <h3 class="font-display text-xl font-semibold text-brand-950 dark:text-brand-50">Album ini belum memiliki foto</h3>
                    <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">Admin dapat menambahkan foto melalui dashboard.</p>
                </div>
            @else
                <div class="mt-8 columns-1 gap-6 [column-fill:_balance] sm:columns-2 xl:columns-3">
                    @foreach ($album->photos as $photo)
                        <article class="mb-6 break-inside-avoid">
                            <div class="group overflow-hidden rounded-3xl border border-brand-200/80 bg-white shadow-sm shadow-brand-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-900/10 dark:border-white/10 dark:bg-night-800 dark:shadow-black/20">
                                <div class="relative overflow-hidden">
                                    <button
                                        type="button"
                                        @click="openPhoto({{ $photo->id }})"
                                        class="focus-brand block w-full cursor-zoom-in"
                                        aria-label="Buka foto {{ $photo->displayTitle() }}"
                                    >
                                        <img
                                            src="{{ $photo->imageUrl() }}"
                                            alt="{{ $photo->displayTitle() }}"
                                            loading="lazy"
                                            class="w-full bg-brand-100 object-cover transition duration-700 group-hover:scale-[1.04] dark:bg-night-700"
                                        >
                                    </button>

                                    <button
                                        type="button"
                                        @click="likePhoto({{ $photo->id }})"
                                        :disabled="likingId === {{ $photo->id }}"
                                        :class="isLiked({{ $photo->id }}) ? 'text-rose-600 dark:text-rose-400' : 'text-brand-900 dark:text-brand-100'"
                                        class="focus-brand absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full border border-white/60 bg-white/85 px-3 py-1.5 text-xs font-semibold shadow-sm backdrop-blur transition hover:bg-white disabled:cursor-wait dark:border-white/10 dark:bg-night-900/80 dark:hover:bg-night-800"
                                        :aria-pressed="isLiked({{ $photo->id }})"
                                        aria-label="Sukai foto {{ $photo->displayTitle() }}"
                                    >
                                        <svg
                                            class="size-4 transition"
                                            :class="isLiked({{ $photo->id }}) ? 'scale-110' : ''"
                                            viewBox="0 0 24 24"
                                            :fill="isLiked({{ $photo->id }}) ? 'currentColor' : 'none'"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M12 21s-7.5-4.6-9.6-9A5.6 5.6 0 0 1 12 6.1 5.6 5.6 0 0 1 21.6 12c-2.1 4.4-9.6 9-9.6 9Z" />
                                        </svg>
                                        <span x-text="counts[{{ $photo->id }}]">{{ $photo->likes_count }}</span>
                                    </button>
                                </div>

                                <div class="p-5">
                                    <button type="button" @click="openPhoto({{ $photo->id }})" class="focus-brand block w-full rounded-lg text-left">
                                        <h3 class="font-display text-lg font-semibold leading-snug text-brand-950 transition group-hover:text-brand-700 dark:text-brand-50 dark:group-hover:text-brand-200">
                                            {{ $photo->displayTitle() }}
                                        </h3>
                                    </button>

                                    <div class="mt-4 flex items-center justify-between border-t border-brand-100 pt-3.5 text-xs text-stone-500 dark:border-white/5 dark:text-stone-400">
                                        <button type="button" @click="openPhoto({{ $photo->id }})" class="focus-brand inline-flex items-center gap-1.5 rounded-full transition hover:text-brand-800 dark:hover:text-brand-200">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.7 8.7 0 0 1-3.8-.9L3 21l1.9-5.6a8.4 8.4 0 1 1 16.1-3.9Z" />
                                            </svg>
                                            <span x-text="commentCounts[{{ $photo->id }}]">{{ $photo->comments_count }}</span>
                                            komentar
                                        </button>

                                        <button type="button" @click="openPhoto({{ $photo->id }})" class="focus-brand inline-flex items-center gap-1 rounded-full font-medium text-brand-800 transition hover:gap-2 hover:text-brand-950 dark:text-brand-300 dark:hover:text-brand-100">
                                            Lihat foto
                                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M5 12h14M13 6l6 6-6 6" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div
                x-show="flash"
                x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="translate-y-4 opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="translate-y-4 opacity-0"
                class="fixed bottom-6 left-1/2 z-[60] w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 rounded-2xl px-4 py-3 text-center text-sm font-medium text-white shadow-xl"
                :class="flashType === 'error' ? 'bg-rose-700' : 'bg-brand-900'"
                role="status"
                aria-live="polite"
            >
                <span x-text="flash"></span>
            </div>

            <div x-show="activePhoto" x-cloak class="fixed inset-0 z-50 flex items-end justify-center sm:items-center sm:p-6" role="dialog" aria-modal="true" aria-label="Detail foto album">
                <div class="absolute inset-0 bg-night-950/80 backdrop-blur-sm" @click="closePhoto()"></div>

                <div class="relative flex max-h-[92vh] w-full max-w-6xl flex-col overflow-hidden rounded-t-3xl bg-white shadow-2xl dark:bg-night-800 sm:rounded-3xl lg:max-h-[88vh] lg:flex-row">
                    <div class="relative shrink-0 bg-night-950 lg:w-[58%]">
                        <img
                            :src="activePhoto?.image_url"
                            :alt="activePhoto?.title"
                            class="h-52 w-full object-cover sm:h-80 lg:h-full lg:max-h-[88vh] lg:object-contain"
                        >

                        <span class="absolute left-4 top-4 rounded-full border border-white/20 bg-night-950/60 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-brand-100 backdrop-blur" x-text="activePhoto?.category_label"></span>

                        <button
                            type="button"
                            @click="closePhoto()"
                            class="focus-brand absolute right-4 top-4 grid size-9 place-items-center rounded-full border border-white/20 bg-night-950/60 text-white backdrop-blur transition hover:bg-night-950/80 lg:hidden"
                            aria-label="Tutup detail foto"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <path d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                    </div>

                    <div class="flex min-h-0 flex-1 flex-col">
                        <div class="flex items-start justify-between gap-4 border-b border-brand-100 p-5 dark:border-white/10 sm:p-6">
                            <div>
                                <h3 class="font-display text-2xl font-semibold leading-snug text-brand-950 dark:text-brand-50" x-text="activePhoto?.title"></h3>
                                <p class="mt-1.5 text-xs font-medium uppercase tracking-[0.16em] text-brand-700 dark:text-brand-400" x-text="activePhoto?.category_label"></p>
                            </div>

                            <button
                                type="button"
                                @click="closePhoto()"
                                class="focus-brand hidden size-9 shrink-0 place-items-center rounded-full border border-brand-200 text-stone-500 transition hover:bg-brand-100 hover:text-brand-900 lg:grid dark:border-white/10 dark:hover:bg-white/10 dark:hover:text-brand-100"
                                aria-label="Tutup detail foto"
                            >
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                    <path d="M6 6l12 12M18 6L6 18" />
                                </svg>
                            </button>
                        </div>

                        <div class="min-h-0 flex-1 space-y-6 overflow-y-auto p-5 sm:p-6">
                            <p class="text-sm leading-relaxed text-stone-600 dark:text-stone-400" x-text="activePhoto?.description || 'Deskripsi album belum ditambahkan.'"></p>

                            <div class="flex flex-wrap items-center gap-3">
                                <button
                                    type="button"
                                    @click="likePhoto(activePhoto.id)"
                                    :disabled="likingId === activePhoto?.id"
                                    :class="activePhoto && isLiked(activePhoto.id) ? 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300' : 'border-brand-200 bg-brand-50 text-brand-900 hover:border-brand-300 dark:border-white/10 dark:bg-white/5 dark:text-brand-100'"
                                    class="focus-brand inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition disabled:cursor-wait"
                                >
                                    <svg
                                        class="size-4"
                                        viewBox="0 0 24 24"
                                        :fill="activePhoto && isLiked(activePhoto.id) ? 'currentColor' : 'none'"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M12 21s-7.5-4.6-9.6-9A5.6 5.6 0 0 1 12 6.1 5.6 5.6 0 0 1 21.6 12c-2.1 4.4-9.6 9-9.6 9Z" />
                                    </svg>
                                    <span x-text="activePhoto ? counts[activePhoto.id] : 0"></span> suka
                                </button>

                                <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white px-4 py-2 text-sm font-medium text-stone-500 dark:border-white/10 dark:bg-white/5 dark:text-stone-400">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.7 8.7 0 0 1-3.8-.9L3 21l1.9-5.6a8.4 8.4 0 1 1 16.1-3.9Z" />
                                    </svg>
                                    <span x-text="activePhoto ? commentCounts[activePhoto.id] : 0"></span> komentar
                                </span>
                            </div>

                            <section>
                                <h4 class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-800 dark:text-brand-300">Komentar pengunjung</h4>

                                <p x-show="activePhoto && activePhoto.comments.length === 0" class="mt-4 rounded-2xl border border-dashed border-brand-200 p-5 text-sm text-stone-500 dark:border-white/10 dark:text-stone-400">
                                    Belum ada komentar. Jadilah yang pertama memberikan masukan.
                                </p>

                                <ul class="mt-4 space-y-3">
                                    <template x-for="comment in activePhoto?.comments ?? []" :key="comment.id">
                                        <li class="rounded-2xl border border-brand-100 bg-brand-50/70 p-4 dark:border-white/5 dark:bg-white/5">
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="text-sm font-semibold text-brand-950 dark:text-brand-100" x-text="comment.name"></span>
                                                <span class="text-[11px] text-stone-400" x-text="comment.created_at"></span>
                                            </div>
                                            <p class="mt-1.5 text-sm leading-relaxed text-stone-600 dark:text-stone-400" x-text="comment.body"></p>
                                        </li>
                                    </template>
                                </ul>
                            </section>
                        </div>

                        <div class="border-t border-brand-100 bg-brand-50/60 p-5 dark:border-white/10 dark:bg-white/[0.03] sm:p-6">
                            <p x-show="formSuccess" x-cloak class="flex items-start gap-2 rounded-2xl border border-emerald-200 bg-emerald-50 p-3.5 text-sm text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                                <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m20 6-11 11-5-5" />
                                </svg>
                                <span x-text="formSuccess"></span>
                            </p>

                            <form x-show="activePhoto && !formSuccess && !hasCommented(activePhoto.id)" x-cloak @submit.prevent="submitComment()" class="space-y-3">
                                <div class="flex items-center justify-between gap-3">
                                    <h4 class="text-sm font-semibold text-brand-950 dark:text-brand-100">Tinggalkan komentar</h4>
                                    <span class="text-[11px] text-stone-400">Satu komentar per foto</span>
                                </div>

                                <input
                                    type="text"
                                    x-model="name"
                                    required
                                    maxlength="60"
                                    placeholder="Nama kamu"
                                    class="focus-brand w-full rounded-xl border border-brand-200 bg-white px-3.5 py-2.5 text-sm text-stone-700 placeholder:text-stone-400 dark:border-white/10 dark:bg-night-900 dark:text-stone-200 dark:placeholder:text-stone-500"
                                >

                                <textarea
                                    x-model="body"
                                    required
                                    minlength="3"
                                    maxlength="1000"
                                    rows="3"
                                    placeholder="Bagikan kesanmu tentang foto ini..."
                                    class="focus-brand w-full resize-none rounded-xl border border-brand-200 bg-white px-3.5 py-2.5 text-sm text-stone-700 placeholder:text-stone-400 dark:border-white/10 dark:bg-night-900 dark:text-stone-200 dark:placeholder:text-stone-500"
                                ></textarea>

                                <p x-show="formError" x-text="formError" x-cloak class="text-xs font-medium text-rose-600 dark:text-rose-400"></p>

                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[11px] leading-relaxed text-stone-400">Komentar tampil setelah dikirim dan dapat dihapus admin jika melanggar.</p>
                                    <button
                                        type="submit"
                                        :disabled="submitting"
                                        class="focus-brand inline-flex shrink-0 items-center gap-2 rounded-full bg-brand-900 px-5 py-2.5 text-sm font-semibold text-brand-50 transition hover:bg-brand-800 disabled:cursor-wait disabled:opacity-70 dark:bg-brand-400 dark:text-night-950 dark:hover:bg-brand-300"
                                    >
                                        <span x-text="submitting ? 'Mengirim...' : 'Kirim'"></span>
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m22 2-7 20-4-9-9-4Z" />
                                            <path d="M22 2 11 13" />
                                        </svg>
                                    </button>
                                </div>
                            </form>

                            <p x-show="activePhoto && hasCommented(activePhoto.id) && !formSuccess" x-cloak class="text-sm text-stone-500 dark:text-stone-400">
                                Kamu sudah mengirim komentar untuk foto ini. Terima kasih!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
