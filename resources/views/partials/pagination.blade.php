@if ($paginator->hasPages())
    <nav class="pagination-bar" aria-label="Navigasi halaman">
        <div class="pagination-info">
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </div>

        <ul class="pagination-list">
            @if ($paginator->onFirstPage())
                <li>
                    <span class="pagination-link" aria-disabled="true">Sebelumnya</span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" class="pagination-link" rel="prev">Sebelumnya</a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pagination-link" aria-disabled="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="pagination-link" aria-current="page">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" class="pagination-link">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" class="pagination-link" rel="next">Berikutnya</a>
                </li>
            @else
                <li>
                    <span class="pagination-link" aria-disabled="true">Berikutnya</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
