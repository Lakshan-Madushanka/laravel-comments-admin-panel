@if ($paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();

        // Desktop window: always show at least 6 page numbers when available.
        if ($lastPage <= 7) {
            $desktopPages = range(1, $lastPage);
        } elseif ($currentPage <= 4) {
            $desktopPages = [1, 2, 3, 4, 5, '...', $lastPage];
        } elseif ($currentPage >= $lastPage - 3) {
            $desktopPages = [1, '...', $lastPage - 4, $lastPage - 3, $lastPage - 2, $lastPage - 1, $lastPage];
        } else {
            $desktopPages = [1, '...', $currentPage - 2, $currentPage - 1, $currentPage, $currentPage + 1, $currentPage + 2, '...', $lastPage];
        }

        // Mobile window: compact set that fits cleanly on narrow viewports.
        if ($lastPage <= 5) {
            $mobilePages = range(1, $lastPage);
        } elseif ($currentPage <= 2) {
            $mobilePages = [1, 2, '...', $lastPage];
        } elseif ($currentPage >= $lastPage - 1) {
            $mobilePages = [1, '...', $lastPage - 1, $lastPage];
        } else {
            $mobilePages = [1, '...', $currentPage, '...', $lastPage];
        }
    @endphp

    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
        <p class="text-center text-xs text-slate-500 tabular-nums sm:text-left">
            Showing
            <span class="font-semibold text-slate-700">{{ number_format($paginator->firstItem() ?? 0) }}</span>
            to
            <span class="font-semibold text-slate-700">{{ number_format($paginator->lastItem() ?? 0) }}</span>
            of
            <span class="font-semibold text-slate-700">{{ number_format($paginator->total()) }}</span>
            results
            <span class="text-slate-400">·</span>
            Page
            <span class="font-semibold text-slate-700">{{ number_format($currentPage) }}</span>
            of
            <span class="font-semibold text-slate-700">{{ number_format($lastPage) }}</span>
        </p>

        {{-- Mobile pagination --}}
        <div class="flex items-center justify-center gap-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Previous" class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-300">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    aria-label="Previous"
                    class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"
                >
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </a>
            @endif

            @foreach ($mobilePages as $page)
                @if ($page === '...')
                    <span aria-disabled="true" class="inline-flex h-8 w-5 shrink-0 items-center justify-center text-xs font-medium text-slate-400">
                        &hellip;
                    </span>
                @elseif ($page === $currentPage)
                    <span
                        aria-current="page"
                        class="inline-flex h-8 min-w-8 shrink-0 items-center justify-center rounded-lg bg-slate-900 px-2 text-xs font-semibold tabular-nums text-white"
                    >
                        {{ $page }}
                    </span>
                @else
                    <a
                        href="{{ $paginator->url($page) }}"
                        aria-label="Go to page {{ $page }}"
                        class="inline-flex h-8 min-w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white px-2 text-xs font-medium tabular-nums text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
                    >
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    aria-label="Next"
                    class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"
                >
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="Next" class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-300">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            @endif
        </div>

        {{-- Tablet & desktop pagination --}}
        <div class="hidden sm:flex sm:flex-wrap sm:items-center sm:gap-1">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Previous" class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-300">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    aria-label="Previous"
                    class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"
                >
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </a>
            @endif

            @foreach ($desktopPages as $page)
                @if ($page === '...')
                    <span aria-disabled="true" class="inline-flex h-8 w-6 shrink-0 items-center justify-center text-xs font-medium text-slate-400">
                        &hellip;
                    </span>
                @elseif ($page === $currentPage)
                    <span
                        aria-current="page"
                        class="inline-flex h-8 min-w-8 shrink-0 items-center justify-center rounded-lg bg-slate-900 px-2 text-xs font-semibold tabular-nums text-white"
                    >
                        {{ $page }}
                    </span>
                @else
                    <a
                        href="{{ $paginator->url($page) }}"
                        aria-label="Go to page {{ $page }}"
                        class="inline-flex h-8 min-w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white px-2 text-xs font-medium tabular-nums text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
                    >
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    aria-label="Next"
                    class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"
                >
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            @else
                <span aria-disabled="true" aria-label="Next" class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-300">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
