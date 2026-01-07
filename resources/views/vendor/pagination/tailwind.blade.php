@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-between items-center mt-4">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="px-2 py-1 text-sm text-gray-500 cursor-not-allowed flex items-center">
                ← Previous
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
                class="px-2 py-1 text-sm text-blue-600 hover:underline flex items-center">
                ← Previous
            </a>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-2 py-1 text-sm text-blue-600 hover:underline flex items-center">
                Next →
            </a>
        @else
            <span class="px-2 py-1 text-sm text-gray-500 cursor-not-allowed flex items-center">
                Next →
            </span>
        @endif
    </nav>
@endif