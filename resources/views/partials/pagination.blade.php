@if($paginator->hasPages())<nav class="pagination" aria-label="Phân trang">
@if($paginator->onFirstPage())<span>Trang trước</span>
@else
<a href="{{ $paginator->previousPageUrl() }}" rel="prev">Trang trước</a>
@endif
<span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
@if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Trang sau</a>
@else
<span>Trang sau</span>
@endif
</nav>
@endif
