@if ($paginator->hasPages())
<nav style="display:flex; flex-direction:column; align-items:center; gap:12px; margin-top:40px;">

    <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; justify-content:center;">

        {{-- Первая --}}
        @if($paginator->onFirstPage())
            <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #d0c9b8; color:#bbb; font-size:13px; cursor:default; background:#f5f2ec;">«</span>
        @else
            <a href="{{ $paginator->url(1) }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #c8bfaa; color:#5a4a2a; font-size:13px; background:#f5f2ec; text-decoration:none; transition:all 0.2s;"
               onmouseover="this.style.background='#1a3a0f';this.style.color='#fff';this.style.borderColor='#1a3a0f'"
               onmouseout="this.style.background='#f5f2ec';this.style.color='#5a4a2a';this.style.borderColor='#c8bfaa'">«</a>
        @endif

        {{-- Назад --}}
        @if($paginator->onFirstPage())
            <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #d0c9b8; color:#bbb; font-size:13px; cursor:default; background:#f5f2ec;">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #c8bfaa; color:#5a4a2a; font-size:13px; background:#f5f2ec; text-decoration:none; transition:all 0.2s;"
               onmouseover="this.style.background='#1a3a0f';this.style.color='#fff';this.style.borderColor='#1a3a0f'"
               onmouseout="this.style.background='#f5f2ec';this.style.color='#5a4a2a';this.style.borderColor='#c8bfaa'">‹</a>
        @endif

        {{-- Номера страниц --}}
        @foreach($elements as $element)
            @if(is_string($element))
                <span style="padding:8px 10px; color:#999; font-size:13px;">…</span>
            @endif
            @if(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $paginator->currentPage())
                        <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #1a3a0f; background:#1a3a0f; color:#fff; font-size:13px; font-weight:600; min-width:38px; text-align:center;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #c8bfaa; color:#5a4a2a; font-size:13px; background:#f5f2ec; text-decoration:none; transition:all 0.2s; min-width:38px; text-align:center;"
                           onmouseover="this.style.background='#1a3a0f';this.style.color='#fff';this.style.borderColor='#1a3a0f'"
                           onmouseout="this.style.background='#f5f2ec';this.style.color='#5a4a2a';this.style.borderColor='#c8bfaa'">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Вперёд --}}
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #c8bfaa; color:#5a4a2a; font-size:13px; background:#f5f2ec; text-decoration:none; transition:all 0.2s;"
               onmouseover="this.style.background='#1a3a0f';this.style.color='#fff';this.style.borderColor='#1a3a0f'"
               onmouseout="this.style.background='#f5f2ec';this.style.color='#5a4a2a';this.style.borderColor='#c8bfaa'">›</a>
        @else
            <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #d0c9b8; color:#bbb; font-size:13px; cursor:default; background:#f5f2ec;">›</span>
        @endif

        {{-- Последняя --}}
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->url($paginator->lastPage()) }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #c8bfaa; color:#5a4a2a; font-size:13px; background:#f5f2ec; text-decoration:none; transition:all 0.2s;"
               onmouseover="this.style.background='#1a3a0f';this.style.color='#fff';this.style.borderColor='#1a3a0f'"
               onmouseout="this.style.background='#f5f2ec';this.style.color='#5a4a2a';this.style.borderColor='#c8bfaa'">»</a>
        @else
            <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #d0c9b8; color:#bbb; font-size:13px; cursor:default; background:#f5f2ec;">»</span>
        @endif

    </div>

    <div style="font-size:12px; color:#999; letter-spacing:0.5px;">
        Показано {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} из {{ $paginator->total() }} записей
    </div>

</nav>
@endif
