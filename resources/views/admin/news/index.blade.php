@extends('layouts.admin')
@section('page-title', 'Новости')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div style="font-size:13px; color:#888;">Всего: {{ $news->total() }}</div>
    <a href="{{ route('admin.news.create') }}" class="btn-primary-green">+ Добавить новость</a>
</div>
<div class="admin-table">
    <table class="table">
        <thead>
            <tr>
                <th>Фото</th>
                <th>Заголовок</th>
                <th>Видео</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($news as $item)
            <tr>
                <td>
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" style="width:48px; height:48px; object-fit:cover; border-radius:8px;">
                    @else
                        <div style="width:48px; height:48px; background:#eaf3de; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:18px;">📰</div>
                    @endif
                </td>
                <td style="font-weight:500;">{{ $item->title }}</td>
                <td>
                    @if($item->videos && count($item->videos) || $item->video_files && count($item->video_files) || $item->video_file)
                        <span style="font-size:20px;">🎬</span>
                    @else
                        <span style="color:#ccc; font-size:13px;">—</span>
                    @endif
                </td>
                <td style="color:#888;">
                    {{ ($item->published_at ?? $item->created_at)->format('d.m.Y') }}
                </td>
                <td>
                    <a href="{{ route('admin.news.edit', $item) }}" class="btn-edit">Изменить</a>
                    <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn-delete" onclick="return confirm('Удалить?')">Удалить</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">Нет новостей</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Пагинация --}}
@if($news->lastPage() > 1)
<div style="display:flex; align-items:center; justify-content:center; gap:6px; margin-top:24px;">

    {{-- Назад --}}
    @if($news->onFirstPage())
        <span style="padding:7px 14px; border-radius:8px; border:1px solid #e0e8e0; color:#ccc; font-size:13px; cursor:default;">←</span>
    @else
        <a href="{{ $news->previousPageUrl() }}"
            style="padding:7px 14px; border-radius:8px; border:1px solid #dde8dd; color:#2d5a1b; font-size:13px; text-decoration:none; transition:background 0.15s;"
            onmouseover="this.style.background='#eaf3de'" onmouseout="this.style.background='#fff'">←</a>
    @endif

    {{-- Страницы --}}
    @for($i = 1; $i <= $news->lastPage(); $i++)
        @if($i == $news->currentPage())
            <span style="padding:7px 14px; border-radius:8px; background:#2d5a1b; color:#fff; font-size:13px; font-weight:600;">{{ $i }}</span>
        @elseif($i == 1 || $i == $news->lastPage() || abs($i - $news->currentPage()) <= 2)
            <a href="{{ $news->url($i) }}"
                style="padding:7px 14px; border-radius:8px; border:1px solid #dde8dd; color:#444; font-size:13px; text-decoration:none;"
                onmouseover="this.style.background='#eaf3de'" onmouseout="this.style.background='#fff'">{{ $i }}</a>
        @elseif(abs($i - $news->currentPage()) == 3)
            <span style="color:#aaa; font-size:13px;">...</span>
        @endif
    @endfor

    {{-- Вперёд --}}
    @if($news->hasMorePages())
        <a href="{{ $news->nextPageUrl() }}"
            style="padding:7px 14px; border-radius:8px; border:1px solid #dde8dd; color:#2d5a1b; font-size:13px; text-decoration:none;"
            onmouseover="this.style.background='#eaf3de'" onmouseout="this.style.background='#fff'">→</a>
    @else
        <span style="padding:7px 14px; border-radius:8px; border:1px solid #e0e8e0; color:#ccc; font-size:13px; cursor:default;">→</span>
    @endif

</div>
<div style="text-align:center; font-size:12px; color:#aaa; margin-top:8px;">
    Страница {{ $news->currentPage() }} из {{ $news->lastPage() }}
</div>
@endif

@endsection
