@extends('layouts.app')
@section('content')

<style>
.articles-section { background: #f8f6f0; }
body.dark .articles-section { background: #0f1f09 !important; }
body.dark .articles-table { background: #1a2e0f !important; border-color: #2d5a1b !important; }
body.dark .article-row { border-color: #2d5a1b !important; }
body.dark .article-row:hover { background: #243d15 !important; }
body.dark .article-title { color: #c8e89a !important; }
body.dark .article-date { color: #6a9a4a !important; }
body.dark .table-head { background: #152e0c !important; }
body.dark .table-head th { color: #a8d878 !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:280px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:rgba(10,30,5,0.7);"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; flex-direction:column; text-align:center; padding:20px;">
        <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Научные материалы</p>
        <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:42px; margin:0;">Статьи</h1>
    </div>
</div>

<div class="articles-section" style="padding:64px 0 80px;">
    <div class="container" style="max-width:900px;">

        <div class="articles-table" style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1px solid #e8e0d0;">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr class="table-head" style="background:#1a3a0f;">
                        <th style="padding:16px 24px; text-align:left; font-size:13px; color:#a8d878; font-weight:500; letter-spacing:0.5px;">Заголовок</th>
                        <th style="padding:16px 24px; text-align:left; font-size:13px; color:#a8d878; font-weight:500; letter-spacing:0.5px; white-space:nowrap; width:180px;">Дата публикации</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                    <tr class="article-row"
                        style="border-bottom:1px solid #f0ead6; cursor:pointer; transition:background 0.15s;"
                        onclick="location.href='{{ route('articles.show', $article) }}'"
                        onmouseover="this.style.background='#f5f2ec'"
                        onmouseout="this.style.background='transparent'">
                        <td style="padding:16px 24px;">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="width:36px; height:36px; background:#eaf3de; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:16px;">📄</div>
                                <span class="article-title" style="font-size:14px; color:#1a3a0f; font-weight:500; line-height:1.4;">{{ $article->title }}</span>
                            </div>
                        </td>
                        <td style="padding:16px 24px;">
                            <span class="article-date" style="font-size:13px; color:#888; white-space:nowrap;">
                                {{ $article->published_at?->translatedFormat('d F Y') ?? $article->created_at->translatedFormat('d F Y') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" style="padding:48px; text-align:center; color:#888; font-size:14px;">
                            Статьи пока не добавлены
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links('vendor.pagination.custom') }}
        </div>

    </div>
</div>

@endsection
