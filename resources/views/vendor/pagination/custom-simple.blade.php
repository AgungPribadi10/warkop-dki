@if ($paginator->hasPages())
<nav style="display:flex; align-items:center; justify-content:center; gap:.75rem; margin-top:1.5rem;">
    @if ($paginator->onFirstPage())
        <span style="padding:.45rem 1.25rem; border-radius:8px; font-size:.8rem; border:1.5px solid #e0d8d0; color:#c5b9ae; cursor:default;">‹ Prev</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" style="padding:.45rem 1.25rem; border-radius:8px; font-size:.8rem; border:1.5px solid #e0d8d0; color:#6b3a1f; text-decoration:none; transition:all .2s;">‹ Prev</a>
    @endif

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" style="padding:.45rem 1.25rem; border-radius:8px; font-size:.8rem; border:1.5px solid #e0d8d0; color:#6b3a1f; text-decoration:none; transition:all .2s;">Next ›</a>
    @else
        <span style="padding:.45rem 1.25rem; border-radius:8px; font-size:.8rem; border:1.5px solid #e0d8d0; color:#c5b9ae; cursor:default;">Next ›</span>
    @endif
</nav>
@endif
