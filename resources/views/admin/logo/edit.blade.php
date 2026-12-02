@extends('layouts.admin')

@section('title', 'Logo Sekolah')
@section('heading', 'Logo Sekolah')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <section class="rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800 sm:p-6">
            <div class="flex flex-wrap items-center gap-5">
                @include('layouts._school-logo', [
                    'class' => 'grid size-24 shrink-0 place-items-center overflow-hidden rounded-3xl bg-brand-900 font-display text-3xl font-semibold text-brand-50 dark:bg-brand-400 dark:text-night-950',
                ])

                <div class="min-w-0 flex-1">
                    <h2 class="font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Logo yang sedang digunakan</h2>
                    <p class="mt-1 text-sm leading-relaxed text-stone-500 dark:text-stone-400">
                        @if ($hasUploadedLogo)
                            Logo hasil unggahan admin tampil di header, footer, dan halaman login.
                        @else
                            Belum ada logo unggahan. Sistem sementara menampilkan huruf D atau berkas cadangan di foto/logo.
                        @endif
                    </p>
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800 sm:p-6">
            <div class="flex flex-col gap-1">
                <h2 class="font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Unggah logo baru</h2>
                <p class="text-xs text-stone-500 dark:text-stone-400">Format PNG, JPG, JPEG, atau WEBP. Maksimal 2MB. Gunakan gambar persegi dengan latar transparan agar hasil terbaik.</p>
            </div>

            <form
                method="POST"
                action="{{ route('admin.logo.update') }}"
                enctype="multipart/form-data"
                class="mt-5 space-y-4"
                x-data="{
                    preview: null,
                    fileName: '',
                    pick(event) {
                        const file = event.target.files?.[0];
                        this.fileName = file ? file.name : '';
                        this.preview = file ? URL.createObjectURL(file) : null;
                    }
                }"
            >
                @csrf
                @method('PUT')

                <label
                    for="logo"
                    class="focus-within:ring-2 focus-within:ring-brand-500 focus-within:ring-offset-2 focus-within:ring-offset-white dark:focus-within:ring-offset-night-800 group flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-brand-300 bg-brand-50/50 px-4 py-8 text-center transition hover:border-brand-400 hover:bg-brand-50 dark:border-white/15 dark:bg-night-900/60 dark:hover:border-brand-500/50 dark:hover:bg-white/[0.03]"
                >
                    <span class="grid size-11 place-items-center rounded-full bg-brand-100 text-brand-700 dark:bg-brand-400/10 dark:text-brand-300">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12" />
                        </svg>
                    </span>

                    <span class="text-sm font-semibold text-brand-900 dark:text-brand-200" x-text="fileName || 'Klik untuk memilih logo'"></span>
                    <span class="text-[11px] text-stone-400">Logo baru akan menggantikan logo lama</span>

                    <input
                        id="logo"
                        name="logo"
                        type="file"
                        accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp"
                        class="sr-only"
                        required
                        @change="pick($event)"
                    >
                </label>

                <div x-show="preview" x-cloak class="flex justify-center">
                    <img :src="preview" alt="Pratinjau logo baru" class="size-24 rounded-2xl border border-brand-200 object-contain p-1 dark:border-white/10">
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="focus-brand inline-flex items-center justify-center gap-2 rounded-xl bg-brand-900 px-5 py-2.5 text-sm font-semibold text-brand-50 shadow-lg shadow-brand-900/15 transition hover:bg-brand-800 dark:bg-brand-400 dark:text-night-950 dark:shadow-none dark:hover:bg-brand-300">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 16V4M7 9l5-5 5 5M5 20h14" />
                        </svg>
                        Simpan Logo
                    </button>
                </div>
            </form>

            @if ($hasUploadedLogo)
                <form method="POST" action="{{ route('admin.logo.destroy') }}" onsubmit="return confirm('Hapus logo unggahan ini?')" class="mt-4 border-t border-brand-100 pt-4 dark:border-white/5">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="focus-brand inline-flex items-center justify-center gap-2 rounded-xl border border-rose-200 px-4 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-500/20 dark:text-rose-400 dark:hover:bg-rose-500/10">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15M10 11v6M14 11v6" />
                        </svg>
                        Hapus Logo
                    </button>
                </form>
            @endif
        </section>
    </div>
@endsection
