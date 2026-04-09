@extends('layouts.app')
@section('meta_description', 'Последние новости заповедника')
@section('content')

<div style="background:#1a3a0f; padding:64px 0 40px; text-align:center; position:relative; overflow:hidden;">
    <div style="position:absolute; inset:0; opacity:0.08; background-image:url('/images/slide_00005.jpg'); background-size:cover; background-position:center;"></div>
    <div style="position:relative; z-index:1;">
        <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Заповедник</p>
        <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:44px; margin-bottom:12px;">Новости</h1>
        <div style="width:60px; height:3px; background:#a8d878; margin:0 auto;"></div>
    </div>
</div>

<div style="background:#f8f6f0; padding:56px 0;">
    <div class="container">
        <div class="row g-4">
            @forelse($news as $item)

            @if($loop->first)
            <div class="col-12">
                <a href="/news/{{ $item->id }}" style="text-decoration:none;">
                    <div style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08); display:flex; min-height:320px; transition:box-shadow 0.2s;"
                         onmouseover="this.style.boxShadow='0 8px 36px rgba(0,0,0,0.15)'"
                         onmouseout="this.style.boxShadow='0 4px 24px rgba(0,0,0,0.08)'">
                        @if($item->image)
                            <div style="flex:0 0 45%; background-image:url('{{ Storage::url($item->image) }}'); background-size:cover; background-position:center;"></div>
                        @else
                            <div style="flex:0 0 45%; background:linear-gradient(135deg,#1a3a0f,#4a7c2f); display:flex; align-items:center; justify-content:center; font-size:64px;">🌿</div>
                        @endif
                        <div style="padding:40px; display:flex; flex-direction:column; justify-content:center;">
                            <div style="background:#eaf3de; color:#2d5a1b; font-size:11px; letter-spacing:2px; text-transform:uppercase; padding:4px 12px; border-radius:20px; display:inline-block; margin-bottom:16px; width:fit-content;">Главная новость</div>
                            <h2 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:28px; margin-bottom:12px; line-height:1.3;">{{ $item->title }}</h2>
                            <p style="color:#666; font-size:15px; line-height:1.7; margin-bottom:20px;">{{ Str::limit(strip_tags($item->content), 180) }}</p>
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-top:auto;">
                                <span style="color:#999; font-size:13px;">{{ $item->created_at->format('d.m.Y') }}</span>
                                <span style="display:inline-block; background:#2d5a1b; color:#fff; padding:10px 24px; border-radius:8px; font-size:14px; font-weight:500; margin-left:24px; white-space:nowrap;">Читать далее →</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            @else
            <div class="col-md-4">
                <a href="/news/{{ $item->id }}" style="text-decoration:none; display:block; height:100%;">
                    <div style="background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,0.07); height:100%; display:flex; flex-direction:column; transition:box-shadow 0.2s; transition:transform 0.2s;"
                         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 28px rgba(0,0,0,0.13)'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.07)'">
                        @if($item->image)
                            <img src="{{ Storage::url($item->image) }}" style="height:200px; object-fit:cover; width:100%;">
                        @else
                            <div style="height:200px; background:linear-gradient(135deg,#2d5a1b,#4a7c2f); display:flex; align-items:center; justify-content:center; font-size:48px;">🌿</div>
                        @endif
                        <div style="padding:20px 24px; display:flex; flex-direction:column; flex:1;">
                            <div style="color:#999; font-size:12px; margin-bottom:8px;">{{ $item->created_at->format('d F Y') }}</div>
                            <div style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:17px; font-weight:600; margin-bottom:10px; line-height:1.4;">{{ $item->title }}</div>
                            <div style="color:#666; font-size:14px; line-height:1.6; margin-bottom:16px; flex:1;">{{ Str::limit(strip_tags($item->content), 100) }}</div>
                            <span style="color:#2d5a1b; font-size:14px; font-weight:500;">Читать →</span>
                        </div>
                    </div>
                </a>
            </div>
            @endif

            @empty
            <div class="col-12 text-center py-5">
                <div style="font-size:64px; margin-bottom:16px;">📰</div>
                <h3 style="font-family:'Playfair Display',serif; color:#1a3a0f;">Новостей пока нет</h3>
                <p style="color:#888;">Заходите позже</p>
            </div>
            @endforelse
        </div>

        {{-- Пагинация --}}
        @if($news->lastPage() > 1)
        <div style="display:flex; align-items:center; justify-content:center; gap:6px; margin-top:40px;">

            @if($news->onFirstPage())
                <span style="padding:9px 18px; border-radius:10px; border:1px solid #e0e8e0; color:#ccc; font-size:14px; cursor:default;">←</span>
            @else
                <a href="{{ $news->previousPageUrl() }}"
                    style="padding:9px 18px; border-radius:10px; border:1px solid #dde8dd; color:#2d5a1b; font-size:14px; text-decoration:none; background:#fff; transition:background 0.15s;"
                    onmouseover="this.style.background='#eaf3de'" onmouseout="this.style.background='#fff'">←</a>
            @endif

            @for($i = 1; $i <= $news->lastPage(); $i++)
                @if($i == $news->currentPage())
                    <span style="padding:9px 18px; border-radius:10px; background:#2d5a1b; color:#fff; font-size:14px; font-weight:600;">{{ $i }}</span>
                @elseif($i == 1 || $i == $news->lastPage() || abs($i - $news->currentPage()) <= 2)
                    <a href="{{ $news->url($i) }}"
                        style="padding:9px 18px; border-radius:10px; border:1px solid #dde8dd; color:#444; font-size:14px; text-decoration:none; background:#fff;"
                        onmouseover="this.style.background='#eaf3de'" onmouseout="this.style.background='#fff'">{{ $i }}</a>
                @elseif(abs($i - $news->currentPage()) == 3)
                    <span style="color:#aaa; font-size:14px; padding:0 4px;">...</span>
                @endif
            @endfor

            @if($news->hasMorePages())
                <a href="{{ $news->nextPageUrl() }}"
                    style="padding:9px 18px; border-radius:10px; border:1px solid #dde8dd; color:#2d5a1b; font-size:14px; text-decoration:none; background:#fff;"
                    onmouseover="this.style.background='#eaf3de'" onmouseout="this.style.background='#fff'">→</a>
            @else
                <span style="padding:9px 18px; border-radius:10px; border:1px solid #e0e8e0; color:#ccc; font-size:14px; cursor:default;">→</span>
            @endif

        </div>
        <div style="text-align:center; font-size:13px; color:#aaa; margin-top:10px;">
            Страница {{ $news->currentPage() }} из {{ $news->lastPage() }}
        </div>
        @endif
    </div>
</div>

@endsection
