@if($paginator->hasPages())
<nav aria-label="Сторінки" class="pager">
    @if(!$paginator->onFirstPage())
        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Попередня сторінка"><x-icon name="chevron-left"/></a>
    @endif
    @foreach($elements as $element)
        @if(is_string($element))
            <span>{{ $element }}</span>
        @else
            @foreach($element as $page => $url)
                @if($page === $paginator->currentPage())
                    <span aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" aria-label="Сторінка {{ $page }}">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach
    @if($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Наступна сторінка"><x-icon name="chevron-right"/></a>
    @endif
</nav>
@endif
