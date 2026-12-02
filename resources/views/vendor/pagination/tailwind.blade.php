@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-xs text-stone-500 dark:text-stone-400">
            Menampilkan
            <span class="font-semibold text-stone-700 dark:text-stone-200">{{ $paginator->firstItem() }}</span>
            –
            <span class="font-semibold text-stone-700 dark:text-stone-200">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-stone-700 dark:text-stone-200">{{ $paginator->total() }}</span>
            data
        </p>

        <div class="flex flex-wrap items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="grid size-8 place-items-center rounded-lg border border-brand-200 text-stone-300 dark:border-white/5 dark:text-stone-600" aria-disabled="true">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="focus-brand grid size-8 place-items-center rounded-lg border border-brand-200 text-stone-600 transition hover:bg-brand-100 dark:border-white/10 dark:text-stone-300 dark:hover:bg-white/5" aria-label="Halaman sebelumnya">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="grid size-8 place-items-center text-xs text-stone-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="grid size-8 place-items-center rounded-lg bg-brand-900 text-xs font-semibold text-brand-50 dark:bg-brand-400 dark:text-night-950">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="focus-brand grid size-8 place-items-center rounded-lg border border-brand-200 text-xs font-medium text-stone-600 transition hover:bg-brand-100 dark:border-white/10 dark:text-stone-300 dark:hover:bg-white/5">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="focus-brand grid size-8 place-items-center rounded-lg border border-brand-200 text-stone-600 transition hover:bg-brand-100 dark:border-white/10 dark:text-stone-300 dark:hover:bg-white/5" aria-label="Halaman berikutnya">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                </a>
            @else
                <span class="grid size-8 place-items-center rounded-lg border border-brand-200 text-stone-300 dark:border-white/5 dark:text-stone-600" aria-disabled="true">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
