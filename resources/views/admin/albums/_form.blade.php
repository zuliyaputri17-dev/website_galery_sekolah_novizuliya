@php
    $isEdit = isset($album);
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('admin.albums.update', $album) : route('admin.albums.store') }}"
    enctype="multipart/form-data"
    class="space-y-6"
    x-data="{
        previews: [],
        fileNames: [],
        pick(event) {
            const files = Array.from(event.target.files ?? []);
            this.fileNames = files.map((file) => file.name);
            this.previews = [];

            files.forEach((file) => {
                const reader = new FileReader();
                reader.onload = (readerEvent) => { this.previews.push(readerEvent.target.result); };
                reader.readAsDataURL(file);
            });
        }
    }"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
            <p class="font-semibold">Periksa kembali data yang diisi:</p>
            <ul class="mt-1 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-[1.5fr_1fr]">
        <section class="space-y-5 rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800 sm:p-6">
            <div>
                <h2 class="font-display text-lg font-semibold text-brand-950 dark:text-brand-50">Informasi album</h2>
                <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">Detail ini akan tampil pada kartu album dan halaman detail publik.</p>
            </div>

            <div>
                <label for="title" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 dark:text-stone-400">Judul album <span class="text-rose-500">*</span></label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $album->title ?? '') }}"
                    required
                    maxlength="120"
                    placeholder="Contoh: Kegiatan Praktikum Kelas XII"
                    class="focus-brand w-full rounded-xl border border-brand-200 bg-brand-50/50 px-4 py-2.5 text-sm text-stone-700 placeholder:text-stone-400 dark:border-white/10 dark:bg-night-900 dark:text-stone-200 dark:placeholder:text-stone-500"
                >
            </div>

            <div>
                <label for="category" class="mb-1.5 block text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 dark:text-stone-400">Kategori <span class="text-rose-500">*</span></label>
                <select
                    id="category"
                    name="category"
                    required
                    class="focus-brand w-full rounded-xl border border-brand-200 bg-brand-50/50 px-4 py-2.5 text-sm text-stone-700 dark:border-white/10 dark:bg-night-900 dark:text-stone-200"
                >
                    <option value="" disabled @selected(! old('category', $album->category->value ?? null))>Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->value }}" @selected(old('category', $album->category->value ?? null) === $category->value)>{{ $category->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="description" class="block text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 dark:text-stone-400">Deskripsi album</label>
                    <span class="text-[10px] text-stone-400">Maks. 1000 karakter</span>
                </div>
                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    maxlength="1000"
                    placeholder="Ceritakan suasana album ini: kegiatan, peserta, atau momen yang ditampilkan..."
                    class="focus-brand w-full resize-none rounded-xl border border-brand-200 bg-brand-50/50 px-4 py-3 text-sm leading-relaxed text-stone-700 placeholder:text-stone-400 dark:border-white/10 dark:bg-night-900 dark:text-stone-200 dark:placeholder:text-stone-500"
                >{{ old('description', $album->description ?? '') }}</textarea>
            </div>
        </section>

        <section class="space-y-4 rounded-2xl border border-brand-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-night-800 sm:p-6">
            <div>
                <h2 class="font-display text-lg font-semibold text-brand-950 dark:text-brand-50">{{ $isEdit ? 'Tambah foto baru (opsional)' : 'Foto album' }} {{ $isEdit ? '' : '*' }}</h2>
                <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">Pilih beberapa foto sekaligus. Format JPG, PNG, atau WEBP, maksimal 5MB per gambar.</p>
            </div>

            <label
                for="images"
                class="focus-within:ring-2 focus-within:ring-brand-500 focus-within:ring-offset-2 focus-within:ring-offset-white dark:focus-within:ring-offset-night-800 group flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-brand-300 bg-brand-50/50 px-4 py-8 text-center transition hover:border-brand-400 hover:bg-brand-50 dark:border-white/15 dark:bg-night-900/60 dark:hover:border-brand-500/50 dark:hover:bg-white/[0.03]"
            >
                <span class="grid size-11 place-items-center rounded-full bg-brand-100 text-brand-700 transition group-hover:bg-brand-200 dark:bg-brand-400/10 dark:text-brand-300">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12" />
                    </svg>
                </span>

                <span class="text-sm font-semibold text-brand-900 dark:text-brand-200" x-text="fileNames.length ? `${fileNames.length} foto dipilih` : 'Klik untuk memilih foto'"></span>
                <span class="text-[11px] text-stone-400" x-text="fileNames.length ? fileNames.join(', ') : 'Bisa pilih banyak foto sekaligus'"></span>

                <input
                    id="images"
                    name="images[]"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="sr-only"
                    multiple
                    @change="pick($event)"
                    {{ $isEdit ? '' : 'required' }}
                >
            </label>

            <div x-show="previews.length" x-cloak class="grid grid-cols-2 gap-3">
                <template x-for="(preview, index) in previews" :key="index">
                    <div class="overflow-hidden rounded-xl border border-brand-200 dark:border-white/10">
                        <img :src="preview" alt="Pratinjau foto baru" class="aspect-[4/3] w-full object-cover">
                    </div>
                </template>
            </div>

            @if ($isEdit)
                <p class="rounded-xl bg-brand-50 px-3 py-2.5 text-[11px] leading-relaxed text-stone-500 dark:bg-night-900 dark:text-stone-400">
                    Foto yang sudah ada tidak berubah. Unggahan baru akan ditambahkan ke bagian akhir album.
                </p>
            @endif
        </section>
    </div>

    <div class="flex flex-col-reverse items-stretch justify-between gap-3 sm:flex-row sm:items-center">
        <a href="{{ route('admin.albums.index') }}" class="focus-brand inline-flex items-center justify-center gap-2 rounded-xl border border-brand-200 px-4 py-2.5 text-sm font-medium text-stone-600 transition hover:bg-brand-50 dark:border-white/10 dark:text-stone-300 dark:hover:bg-white/5">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6" /></svg>
            Batal
        </a>

        <button type="submit" class="focus-brand inline-flex items-center justify-center gap-2 rounded-xl bg-brand-900 px-5 py-2.5 text-sm font-semibold text-brand-50 shadow-lg shadow-brand-900/15 transition hover:bg-brand-800 dark:bg-brand-400 dark:text-night-950 dark:shadow-none dark:hover:bg-brand-300">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
                <path d="M17 21v-8H7v8M7 3v5h8" />
            </svg>
            {{ $isEdit ? 'Simpan Perubahan' : 'Buat Album' }}
        </button>
    </div>
</form>
