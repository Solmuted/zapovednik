@extends('layouts.app')
@section('content')

<style>
.article-show-section { background: #f8f6f0; }
body.dark .article-show-section { background: #0f1f09 !important; }
body.dark .article-show-card { background: #1a2e0f !important; }
body.dark .article-show-title { color: #c8e89a !important; }
body.dark .article-show-content { color: #8aaa6a !important; }
body.dark .article-show-date { color: #6a9a4a !important; }
</style>

<div class="article-show-section" style="padding:60px 0 80px;">
    <div class="container" style="max-width:860px;">

        <a href="/articles"
           style="display:inline-flex; align-items:center; gap:8px; color:#1a3a0f; text-decoration:none; font-size:14px; margin-bottom:32px; border:1.5px solid #c8bfaa; padding:8px 18px; border-radius:8px; background:#fff; transition:all 0.2s;"
           onmouseover="this.style.background='#1a3a0f';this.style.color='#fff'"
           onmouseout="this.style.background='#fff';this.style.color='#1a3a0f'">
            ← Назад к статьям
        </a>

        <div class="article-show-card" style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08);">

            @if($article->image)
            <div style="height:360px; overflow:hidden;">
                <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}"
                     style="width:100%; height:100%; object-fit:cover;">
            </div>
            @endif

            <div style="padding:40px;">
                <div class="article-show-date" style="font-size:12px; color:#888; letter-spacing:2px; text-transform:uppercase; margin-bottom:12px;">
                    📅 {{ $article->published_at?->translatedFormat('d F Y') ?? $article->created_at->translatedFormat('d F Y') }}
                </div>

                <h1 class="article-show-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:28px; margin-bottom:28px; line-height:1.3;">
                    {{ $article->title }}
                </h1>

                <div style="display:flex; align-items:center; gap:16px; margin-bottom:28px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <span style="font-size:11px; color:#4a7c2f; letter-spacing:3px; text-transform:uppercase;">Содержание</span>
                    <div style="flex:1; height:1px; background:#e8e0d0;"></div>
                </div>

                <div class="article-show-content" style="color:#444; font-size:15px; line-height:1.9; white-space:pre-line;">
                    {!! nl2br(e($article->content)) !!}
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
