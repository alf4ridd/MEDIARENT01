@if ($paginator->hasPages())
<nav class="pager" role="navigation" aria-label="Halaman">
    @if ($paginator->onFirstPage())
        <span class="disabled" aria-disabled="true">‹</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya">‹</a>
    @endif

    @foreach ($elements as $element)
        @if (is_string($element))
            <span class="gap">{{ $element }}</span>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="current" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya">›</a>
    @else
        <span class="disabled" aria-disabled="true">›</span>
    @endif
</nav>
@endif