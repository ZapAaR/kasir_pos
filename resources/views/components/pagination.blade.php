@props(['paginator'])

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="mt-4">
        <div class="flex items-center justify-between">
            @if ($paginator->onFirstPage())
                <span class="text-gray-400">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}">
                    Sebelumnya
                </a>
            @endif

            <span class="text-sm text-gray-600">
                Halaman {{ $paginator->currentPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}">
                    Selanjutnya
                </a>
            @else
                <span class="text-gray-400">Selanjutnya</span>
            @endif
        </div>
    </nav>
@endif
