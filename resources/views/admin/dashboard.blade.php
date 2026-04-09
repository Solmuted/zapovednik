@extends('layouts.admin')
@section('page-title', 'Дашборд')
@section('content')

{{-- ПРИВЕТСТВИЕ --}}
<div style="background:linear-gradient(135deg, #1a3a0f, #2d5a1b); border-radius:16px; padding:32px; margin-bottom:28px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
    <div>
        <p style="color:#a8d878; font-size:12px; letter-spacing:2px; text-transform:uppercase; margin-bottom:8px;">Добро пожаловать</p>
        <h2 style="font-family:'Playfair Display',serif; color:#fff; font-size:28px; margin-bottom:4px;">{{ auth()->user()->name }}</h2>
        <p style="color:rgba(255,255,255,0.6); font-size:14px; margin:0;">{{ now()->format('d F Y') }} · Панель управления</p>
    </div>
    <div style="text-align:right;">
        <div style="color:#a8d878; font-size:12px; margin-bottom:4px;">Последний вход</div>
        <div style="color:#fff; font-size:14px;">{{ now()->format('H:i') }}</div>
    </div>
</div>

{{-- ОСНОВНЫЕ СТАТЫ --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-hover" style="background:#fff; border-radius:14px; padding:20px; border:1px solid #e8ede8; text-align:center;" onclick="location.href='{{ route('admin.animals.index') }}'">
            <div style="font-size:32px; margin-bottom:8px;">🐾</div>
            <div style="font-family:'Playfair Display',serif; font-size:36px; color:#1a3a0f; font-weight:700; line-height:1;">{{ $stats['animals'] }}</div>
            <div style="font-size:12px; color:#888; margin-top:6px; text-transform:uppercase; letter-spacing:1px;">Животных</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-hover" style="background:#fff; border-radius:14px; padding:20px; border:1px solid #e8ede8; text-align:center;" onclick="location.href='{{ route('admin.news.index') }}'">
            <div style="font-size:32px; margin-bottom:8px;">📰</div>
            <div style="font-family:'Playfair Display',serif; font-size:36px; color:#1a3a0f; font-weight:700; line-height:1;">{{ $stats['news'] }}</div>
            <div style="font-size:12px; color:#888; margin-top:6px; text-transform:uppercase; letter-spacing:1px;">Новостей</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-hover" style="background:#fff; border-radius:14px; padding:20px; border:1px solid #e8ede8; text-align:center;" onclick="location.href='{{ route('admin.users.index') }}'">
            <div style="font-size:32px; margin-bottom:8px;">👥</div>
            <div style="font-family:'Playfair Display',serif; font-size:36px; color:#1a3a0f; font-weight:700; line-height:1;">{{ $stats['users'] }}</div>
            <div style="font-size:12px; color:#888; margin-top:6px; text-transform:uppercase; letter-spacing:1px;">Пользователей</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-hover" style="background:#fff; border-radius:14px; padding:20px; border:1px solid #e8ede8; text-align:center;">
            <div style="font-size:32px; margin-bottom:8px;">💬</div>
            <div style="font-family:'Playfair Display',serif; font-size:36px; color:#1a3a0f; font-weight:700; line-height:1;">{{ $stats['comments'] }}</div>
            <div style="font-size:12px; color:#888; margin-top:6px; text-transform:uppercase; letter-spacing:1px;">Комментариев</div>
        </div>
    </div>
</div>

{{-- СТАТУСЫ ЖИВОТНЫХ --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div style="background:#fff; border-radius:14px; padding:20px; border:1px solid #e8ede8; display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; background:#fef3c720; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:24px;">⚠️</div>
            <div>
                <div style="font-size:12px; color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Редких</div>
                <div style="font-family:'Playfair Display',serif; font-size:28px; color:#f59e0b; font-weight:700;">{{ $stats['rare'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div style="background:#fff; border-radius:14px; padding:20px; border:1px solid #e8ede8; display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; background:#fee2e220; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:24px;">🚨</div>
            <div>
                <div style="font-size:12px; color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Исчезающих</div>
                <div style="font-family:'Playfair Display',serif; font-size:28px; color:#ef4444; font-weight:700;">{{ $stats['endangered'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div style="background:#fff; border-radius:14px; padding:20px; border:1px solid #e8ede8; display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; background:#dbeafe20; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:24px;">🛡️</div>
            <div>
                <div style="font-size:12px; color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Охраняемых</div>
                <div style="font-family:'Playfair Display',serif; font-size:28px; color:#3b82f6; font-weight:700;">{{ $stats['protected'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- БЫСТРЫЕ ДЕЙСТВИЯ --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div style="background:#fff; border-radius:14px; padding:20px; border:1px solid #e8ede8;">
            <div style="font-size:13px; color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:16px;">Быстрые действия</div>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
		    <a href="{{ route('admin.animals.create') }}" class="quick-action">🐾 Добавить животное</a>
		    <a href="{{ route('admin.news.create') }}" class="quick-action">📰 Добавить новость</a>
		    <a href="{{ route('admin.users.index') }}" class="quick-action">👥 Пользователи</a>
		    <a href="{{ route('admin.logs') }}" class="quick-action">📋 Логи входов</a>
		    <a href="/" target="_blank" class="quick-action quick-action-gray">🌿 Открыть сайт</a>
		</div>
        </div>
    </div>
</div>

{{-- ТАБЛИЦЫ --}}
<div class="row g-4">
    <div class="col-md-6">
        <div style="background:#fff; border-radius:14px; border:1px solid #e8ede8; overflow:hidden;">
            <div style="padding:16px 20px; border-bottom:1px solid #f0f4f0; display:flex; justify-content:space-between; align-items:center;">
                <div style="font-family:'Playfair Display',serif; font-size:16px; color:#1a3a0f;">Последние животные</div>
                <a href="{{ route('admin.animals.index') }}" style="font-size:12px; color:#4a7c2f; text-decoration:none;">Все →</a>
            </div>
            @foreach($latestAnimals as $animal)
            <div style="display:flex; align-items:center; gap:12px; padding:12px 20px; border-bottom:1px solid #f8f8f8;">
                @if($animal->image)
                    <img src="{{ Storage::url($animal->image) }}" style="width:40px; height:40px; border-radius:8px; object-fit:cover; flex-shrink:0;">
                @else
                    <div style="width:40px; height:40px; background:#eaf3de; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0;">🐾</div>
                @endif
                <div style="flex:1; min-width:0;">
                    <div style="font-size:14px; font-weight:500; color:#1a3a0f; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $animal->title }}</div>
                    <div style="font-size:12px; color:#888;">{{ $animal->created_at->format('d.m.Y') }}</div>
                </div>
                <span style="background:{{ $animal->status_color }}20; color:{{ $animal->status_color }}; border:1px solid {{ $animal->status_color }}; padding:2px 8px; border-radius:20px; font-size:11px; white-space:nowrap;">
                    {{ $animal->status_label }}
                </span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-6">
        <div style="background:#fff; border-radius:14px; border:1px solid #e8ede8; overflow:hidden;">
            <div style="padding:16px 20px; border-bottom:1px solid #f0f4f0; display:flex; justify-content:space-between; align-items:center;">
                <div style="font-family:'Playfair Display',serif; font-size:16px; color:#1a3a0f;">Последние входы</div>
                <a href="{{ route('admin.logs') }}" style="font-size:12px; color:#4a7c2f; text-decoration:none;">Все →</a>
            </div>
            @foreach($latestLogs as $log)
            <div style="padding:12px 20px; border-bottom:1px solid #f8f8f8;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div style="font-size:14px; font-weight:500; color:#1a3a0f;">{{ $log->user->name ?? '—' }}</div>
                        <div style="font-size:12px; color:#888;">{{ $log->user->email ?? '' }} · <code style="background:#f0f4f0; padding:1px 6px; border-radius:4px; font-size:11px;">{{ $log->ip }}</code></div>
                    </div>
                    <div style="font-size:12px; color:#888; white-space:nowrap; margin-left:12px;">{{ $log->created_at->format('d.m H:i') }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection