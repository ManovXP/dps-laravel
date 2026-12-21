@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="soft-btn" aria-disabled="true">← Sebelumnya</span>
        @else
            <a class="soft-btn" href="{{ $paginator->previousPageUrl() }}">← Sebelumnya</a>
        @endif

        <span class="pagination-status">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="soft-btn" href="{{ $paginator->nextPageUrl() }}">Berikutnya →</a>
        @else
            <span class="soft-btn" aria-disabled="true">Berikutnya →</span>
        @endif
    </nav>
@endif
