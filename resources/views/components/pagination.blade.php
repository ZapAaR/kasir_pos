@props(['paginator'])

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="mt-4">
        {{ $paginator->onEachSide(1)->links() }}
    </nav>
@endif
