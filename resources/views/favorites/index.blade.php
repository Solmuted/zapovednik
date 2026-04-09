@extends('layouts.app')
@section('content')
<div style="background:#1a3a0f; padding:48px 0 32px; text-align:center;">
    <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:40px;">Избранные животные</h1>
    <div style="width:60px; height:3px; background:#a8d878; margin:12px auto 0;"></div>
</div>
<div style="background:#f8f6f0; padding:48px 0;">
    <div class="container">
        <div class="row g-4">
            @forelse($animals as $animal)
            <div class="col-md-4">
                <div class="animal-card">
                    @if($animal->image)
                        <img src="{{ Storage::url($animal->image) }}" alt="{{ $animal->title }}">
                    @else
                        <div class="no-photo">Нет фото</div>
                    @endif
                    <div class="card-body">
                        <span style="display:inline-block; background:{{ $animal->status_color }}20; color:{{ $animal->status_color }}; border:1px solid {{ $animal->status_color }}; padding:2px 10px; border-radius:20px; font-size:11px; margin-bottom:8px;">{{ $animal->status_label }}</span>
                        <h5 class="card-title mb-2">{{ $animal->title }}</h5>
                        <p class="card-text mb-3">{{ Str::limit($animal->description, 100) }}</p>
                        <a href="/animals/{{ $animal->id }}" class="btn-green">Подробнее</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Вы ещё не добавили животных в избранное</p>
                <a href="/animals" class="btn-green">Смотреть всех животных</a>
            </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $animals->links() }}</div>
    </div>
</div>
@endsection