@extends('layouts.admin')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Playfair Display',serif; color:#fff; margin:0;">📝 Статьи</h4>
    <a href="{{ route('admin.articles.create') }}"
       style="background:#2d5a1b; color:#fff; padding:10px 24px; border-radius:8px; text-decoration:none; font-size:14px; border:1px solid #4a7c2f; transition:background 0.2s;"
       onmouseover="this.style.background='#4a7c2f'" onmouseout="this.style.background='#2d5a1b'">
        + Добавить статью
    </a>
</div>

<div style="background:#1e3a12; border-radius:16px; overflow:hidden; border:1px solid #2d5a1b;">
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#152e0c; border-bottom:2px solid #2d5a1b;">
                <th style="padding:14px 20px; text-align:left; font-size:12px; color:#a8d878; letter-spacing:1px; text-transform:uppercase;">Заголовок</th>
                <th style="padding:14px 20px; text-align:left; font-size:12px; color:#a8d878; letter-spacing:1px; text-transform:uppercase; width:180px;">Дата</th>
                <th style="padding:14px 20px; text-align:center; font-size:12px; color:#a8d878; letter-spacing:1px; text-transform:uppercase; width:160px;">Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
            <tr style="border-bottom:1px solid #2a4e18; transition:background 0.15s;"
                onmouseover="this.style.background='#243d15'"
                onmouseout="this.style.background='transparent'">
                <td style="padding:14px 20px; color:#c8e89a; font-size:14px; font-weight:500;">{{ $article->title }}</td>
                <td style="padding:14px 20px; color:#6a9a4a; font-size:13px; white-space:nowrap;">
                    {{ $article->published_at?->format('d.m.Y') ?? $article->created_at->format('d.m.Y') }}
                </td>
                <td style="padding:14px 20px; text-align:center;">
                    <a href="{{ route('admin.articles.edit', $article) }}"
                       style="display:inline-block; background:#1a3a0f; color:#a8d878; padding:6px 14px; border-radius:6px; text-decoration:none; font-size:12px; margin-right:4px; border:1px solid #2d5a1b; transition:all 0.2s;"
                       onmouseover="this.style.background='#2d5a1b'" onmouseout="this.style.background='#1a3a0f'">✏️ Изменить</a>
                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" style="display:inline;"
                          onsubmit="return confirm('Удалить статью?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                style="background:#3a1212; color:#f87171; padding:6px 14px; border-radius:6px; border:1px solid #7f1d1d; font-size:12px; cursor:pointer; transition:all 0.2s;"
                                onmouseover="this.style.background='#7f1d1d'" onmouseout="this.style.background='#3a1212'">🗑️ Удалить</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="padding:48px; text-align:center; color:#4a7a2a; font-size:14px;">📝 Статьи пока не добавлены</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="display:flex; justify-content:center; margin-top:24px;">
    {{ $articles->links('vendor.pagination.custom') }}
</div>

@endsection
