@if ($paginator->hasPages())
<nav class="pagination" aria-label="Halaman">
  @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $halaman => $url)
    <a class="page-btn {{ $halaman === $paginator->currentPage() ? 'active' : '' }}" href="{{ $url }}"
       @if ($halaman === $paginator->currentPage()) aria-current="page" @endif>{{ $halaman }}</a>
  @endforeach
  @if ($paginator->hasMorePages())
    <a class="page-btn" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>
  @endif
</nav>
@endif
