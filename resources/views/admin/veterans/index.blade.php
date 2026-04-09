@extends('layouts.admin')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="font-family:'Playfair Display',serif; color:#fff; margin:0; text-shadow:0 1px 4px rgba(0,0,0,0.4);">🎖️ Ветераны</h4>
    <a href="{{ route('admin.veterans.create') }}"
       style="background:#2d5a1b; color:#fff; padding:10px 24px; border-radius:8px; text-decoration:none; font-size:14px; border:1px solid #4a7c2f; transition:background 0.2s;"
       onmouseover="this.style.background='#4a7c2f'"
       onmouseout="this.style.background='#2d5a1b'">
        + Добавить ветерана
    </a>
</div>

@if(session('success'))
    <div style="background:#d4edda; color:#155724; padding:12px 20px; border-radius:8px; margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

<div style="background:#1e3a12; border-radius:16px; overflow:hidden; border:1px solid #2d5a1b;">
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#152e0c; border-bottom:2px solid #2d5a1b;">
                <th style="padding:14px 20px; text-align:left; font-size:12px; color:#a8d878; letter-spacing:1px; text-transform:uppercase; width:60px;">Фото</th>
                <th style="padding:14px 20px; text-align:left; font-size:12px; color:#a8d878; letter-spacing:1px; text-transform:uppercase;">Имя</th>
                <th style="padding:14px 20px; text-align:left; font-size:12px; color:#a8d878; letter-spacing:1px; text-transform:uppercase;">Дата</th>
                <th style="padding:14px 20px; text-align:left; font-size:12px; color:#a8d878; letter-spacing:1px; text-transform:uppercase;">Биография</th>
                <th style="padding:14px 20px; text-align:center; font-size:12px; color:#a8d878; letter-spacing:1px; text-transform:uppercase; width:160px;">Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($veterans as $veteran)
            <tr style="border-bottom:1px solid #2a4e18; transition:background 0.15s; cursor:default;"
                onmouseover="this.style.background='#243d15'"
                onmouseout="this.style.background='transparent'">
                <td style="padding:12px 20px;">
                    @if($veteran->image)
                        <img src="{{ Storage::url($veteran->image) }}" alt=""
                             style="width:48px; height:48px; border-radius:10px; object-fit:cover; border:2px solid #2d5a1b;">
                    @else
                        <div style="width:48px; height:48px; border-radius:10px; background:#152e0c; border:2px solid #2d5a1b; display:flex; align-items:center; justify-content:center; font-size:22px;">🎖️</div>
                    @endif
                </td>
                <td style="padding:12px 20px; font-weight:600; color:#c8e89a; font-size:14px;">
                    {{ $veteran->name }}
                </td>
                <td style="padding:12px 20px; color:#6a9a4a; font-size:13px; white-space:nowrap;">
                    {{ $veteran->published_at?->format('d.m.Y H:i') ?? $veteran->created_at->format('d.m.Y H:i') }}
                </td>
                <td style="padding:12px 20px; color:#8aaa6a; font-size:13px; line-height:1.5;">
                    {{ Str::limit($veteran->biography, 80) }}
                </td>
                <td style="padding:12px 20px; text-align:center;">
                <a href="{{ route('admin.veterans.show', $veteran) }}"
                   style="display:inline-block; background:#152e0c; color:#6a9a4a; padding:6px 14px; border-radius:6px; text-decoration:none; font-size:12px; margin-right:4px; border:1px solid #2d5a1b; transition:all 0.2s;"
                   onmouseover="this.style.background='#1a3a0f';this.style.color='#a8d878'"
                   onmouseout="this.style.background='#152e0c';this.style.color='#6a9a4a'">
                    👁️ Просмотр
                </a>
                    <a href="{{ route('admin.veterans.edit', $veteran) }}"
                       style="display:inline-block; background:#1a3a0f; color:#a8d878; padding:6px 14px; border-radius:6px; text-decoration:none; font-size:12px; margin-right:4px; border:1px solid #2d5a1b; transition:all 0.2s;"
                       onmouseover="this.style.background='#2d5a1b'"
                       onmouseout="this.style.background='#1a3a0f'">
                        ✏️ Изменить
                    </a>
                    <form action="{{ route('admin.veterans.destroy', $veteran) }}" method="POST" style="display:inline;"
                          onsubmit="return confirm('Удалить ветерана?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                style="background:#3a1212; color:#f87171; padding:6px 14px; border-radius:6px; border:1px solid #7f1d1d; font-size:12px; cursor:pointer; transition:all 0.2s;"
                                onmouseover="this.style.background='#7f1d1d'"
                                onmouseout="this.style.background='#3a1212'">
                            🗑️ Удалить
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:48px; text-align:center; color:#4a7a2a; font-size:14px;">
                    🎖️ Ветераны пока не добавлены
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="display:flex; flex-direction:column; align-items:center; gap:12px; margin-top:32px;">

    <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; justify-content:center;">

        {{-- Первая --}}
        @if($veterans->onFirstPage())
            <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #2a4e18; color:#4a7a2a; font-size:13px; cursor:default; background:#152e0c;">«</span>
        @else
            <a href="{{ $veterans->url(1) }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #2d5a1b; color:#a8d878; font-size:13px; background:#152e0c; text-decoration:none; transition:all 0.2s;"
               onmouseover="this.style.background='#1a3a0f';this.style.borderColor='#a8d878'"
               onmouseout="this.style.background='#152e0c';this.style.borderColor='#2d5a1b'">«</a>
        @endif

        {{-- Назад --}}
        @if($veterans->onFirstPage())
            <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #2a4e18; color:#4a7a2a; font-size:13px; cursor:default; background:#152e0c;">‹</span>
        @else
            <a href="{{ $veterans->previousPageUrl() }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #2d5a1b; color:#a8d878; font-size:13px; background:#152e0c; text-decoration:none; transition:all 0.2s;"
               onmouseover="this.style.background='#1a3a0f';this.style.borderColor='#a8d878'"
               onmouseout="this.style.background='#152e0c';this.style.borderColor='#2d5a1b'">‹</a>
        @endif

        {{-- Номера страниц --}}
        @foreach($veterans->getUrlRange(1, $veterans->lastPage()) as $page => $url)
            @if($page == $veterans->currentPage())
                <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #a8d878; background:#2d5a1b; color:#fff; font-size:13px; font-weight:600; min-width:38px; text-align:center;">{{ $page }}</span>
            @else
                <a href="{{ $url }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #2d5a1b; color:#a8d878; font-size:13px; background:#152e0c; text-decoration:none; transition:all 0.2s; min-width:38px; text-align:center;"
                   onmouseover="this.style.background='#1a3a0f';this.style.borderColor='#a8d878'"
                   onmouseout="this.style.background='#152e0c';this.style.borderColor='#2d5a1b'">{{ $page }}</a>
            @endif
        @endforeach

        {{-- Вперёд --}}
        @if($veterans->hasMorePages())
            <a href="{{ $veterans->nextPageUrl() }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #2d5a1b; color:#a8d878; font-size:13px; background:#152e0c; text-decoration:none; transition:all 0.2s;"
               onmouseover="this.style.background='#1a3a0f';this.style.borderColor='#a8d878'"
               onmouseout="this.style.background='#152e0c';this.style.borderColor='#2d5a1b'">›</a>
        @else
            <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #2a4e18; color:#4a7a2a; font-size:13px; cursor:default; background:#152e0c;">›</span>
        @endif

        {{-- Последняя --}}
        @if($veterans->hasMorePages())
            <a href="{{ $veterans->url($veterans->lastPage()) }}" style="padding:8px 14px; border-radius:8px; border:1.5px solid #2d5a1b; color:#a8d878; font-size:13px; background:#152e0c; text-decoration:none; transition:all 0.2s;"
               onmouseover="this.style.background='#1a3a0f';this.style.borderColor='#a8d878'"
               onmouseout="this.style.background='#152e0c';this.style.borderColor='#2d5a1b'">»</a>
        @else
            <span style="padding:8px 14px; border-radius:8px; border:1.5px solid #2a4e18; color:#4a7a2a; font-size:13px; cursor:default; background:#152e0c;">»</span>
        @endif

    </div>

    <div style="font-size:12px; color:#4a7a2a; letter-spacing:0.5px;">
        Показано {{ $veterans->firstItem() }}–{{ $veterans->lastItem() }} из {{ $veterans->total() }} записей
    </div>

</div>

@endsection
