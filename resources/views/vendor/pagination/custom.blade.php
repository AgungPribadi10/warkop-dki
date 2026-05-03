@if ($paginator->hasPages())
<nav style="display:flex; align-items:center; justify-content:center; gap:.5rem; margin-top:1.5rem; flex-wrap:wrap;">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span style="padding:.45rem .875rem; border-radius:8px; font-size:.8rem; border:1.5px solid #e0d8d0; color:#c5b9ae; cursor:default;">‹ Prev</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" style="padding:.45rem .875rem; border-radius:8px; font-size:.8rem; border:1.5px solid #e0d8d0; color:#6b3a1f; text-decoration:none; transition:all .2s;" onmouseover="this.style.background='#6b3a1f';this.style.color='#fff';this.style.borderColor='#6b3a1f'" onmouseout="this.style.background='';this.style.color='#6b3a1f';this.style.borderColor='#e0d8d0'">‹ Prev</a>
    @endif

    {{-- Pages --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span style="padding:.45rem .75rem; font-size:.8rem; color:#7a6052;">{{ $element }}</span>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span style="padding:.45rem .875rem; border-radius:8px; font-size:.8rem; font-weight:700; background:linear-gradient(135deg,#6b3a1f,#c47c3e); color:#fff; border:1.5px solid #6b3a1f;">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" style="padding:.45rem .875rem; border-radius:8px; font-size:.8rem; border:1.5px solid #e0d8d0; color:#6b3a1f; text-decoration:none; transition:all .2s;" onmouseover="this.style.background='#6b3a1f';this.style.color='#fff';this.style.borderColor='#6b3a1f'" onmouseout="this.style.background='';this.style.color='#6b3a1f';this.style.borderColor='#e0d8d0'">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" style="padding:.45rem .875rem; border-radius:8px; font-size:.8rem; border:1.5px solid #e0d8d0; color:#6b3a1f; text-decoration:none; transition:all .2s;" onmouseover="this.style.background='#6b3a1f';this.style.color='#fff';this.style.borderColor='#6b3a1f'" onmouseout="this.style.background='';this.style.color='#6b3a1f';this.style.borderColor='#e0d8d0'">Next ›</a>
    @else
        <span style="padding:.45rem .875rem; border-radius:8px; font-size:.8rem; border:1.5px solid #e0d8d0; color:#c5b9ae; cursor:default;">Next ›</span>
    @endif
</nav>
@endif
