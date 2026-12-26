@props(['paginator', 'translated' => false])

<nav class="vj-hotel-pages">
    @if($paginator->previousPageUrl())
        <a href="{{ $paginator->previousPageUrl() }}">{{ $translated ? __('Previous') : 'Previous' }}</a>
    @endif
    <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
    @if($paginator->nextPageUrl())
        <a href="{{ $paginator->nextPageUrl() }}">{{ $translated ? __('Next') : 'Next' }}</a>
    @endif
</nav>
