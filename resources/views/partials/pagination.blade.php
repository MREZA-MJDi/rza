{{-- Use: {{ $items->links('partials.pagination') }} (themed through room tokens) --}}
@if($paginator->hasPages())
    <nav class="pager" aria-label="{{ __('house.common.pages') }}">
        @if($paginator->onFirstPage())
            <span aria-disabled="true"><x-icon name="chev-left" class="flip-rtl"/></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('house.common.prev') }}"><x-icon name="chev-left" class="flip-rtl"/></a>
        @endif

        @for($page = 1; $page <= $paginator->lastPage(); $page++)
            @if($page === $paginator->currentPage())
                <span aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
        @endfor

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('house.common.next') }}"><x-icon name="chev-right" class="flip-rtl"/></a>
        @else
            <span aria-disabled="true"><x-icon name="chev-right" class="flip-rtl"/></span>
        @endif
    </nav>
@endif
