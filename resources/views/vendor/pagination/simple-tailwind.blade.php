@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="join">
        @if ($paginator->onFirstPage())
            <span class="join-item btn btn-outline btn-disabled" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                {!! __('pagination.previous') !!}
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="join-item btn btn-outline" aria-label="{{ __('pagination.previous') }}">
                {!! __('pagination.previous') !!}
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="join-item btn btn-outline" aria-label="{{ __('pagination.next') }}">
                {!! __('pagination.next') !!}
            </a>
        @else
            <span class="join-item btn btn-outline btn-disabled" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                {!! __('pagination.next') !!}
            </span>
        @endif
    </nav>
@endif
