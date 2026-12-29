@if ($paginator->hasPages())
    <nav class="d-flex flex-wrap justify-content-between align-items-center gap-2" aria-label="Halaman">
        <span class="redup small">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data</span>
        <ul class="pagination">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li @class(['page-item', 'active' => $page === $paginator->currentPage()])>
                            <a class="page-link" href="{{ $url }}" @if ($page === $paginator->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                        </li>
                    @endforeach
                @endif
            @endforeach
        </ul>
    </nav>
@endif
