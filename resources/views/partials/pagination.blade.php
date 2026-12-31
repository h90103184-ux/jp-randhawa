@if ($paginator->hasPages())
    <nav aria-label="Pages" class="flex flex-wrap gap-2 font-semibold">
        @if (! $paginator->onFirstPage())
            <a class="btn btn-line" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="grid size-12 place-items-center rounded-full">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span aria-current="page" class="grid size-12 place-items-center rounded-full bg-black text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Page {{ $page }}" class="grid size-12 place-items-center rounded-full border border-line hover:border-black">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a class="btn btn-line" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
        @endif
    </nav>
@endif
