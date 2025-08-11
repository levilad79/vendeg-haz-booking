@if ($paginator->hasPages())
    <nav class="flex items-center gap-2">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="px-3 py-1 border rounded opacity-50">‹</span>
        @else
            <a class="px-3 py-1 border rounded" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹</a>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="px-3 py-1 border rounded" href="{{ $paginator->nextPageUrl() }}" rel="next">›</a>
        @else
            <span class="px-3 py-1 border rounded opacity-50">›</span>
        @endif
    </nav>
@endif
