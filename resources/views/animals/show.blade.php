@extends('layouts.app')
@section('meta_description', $animal->title . ' — ' . Str::limit($animal->description, 150))
@section('title', $animal->title . ' — Заповедник')
@section('content')

<div style="background:#1a3a0f; padding:48px 0 32px; text-align:center; position:relative; overflow:hidden;">
    @if($animal->image)
    <div style="position:absolute; inset:0; background-image:url('{{ Storage::url($animal->image) }}'); background-size:cover; background-position:center; opacity:0.15;"></div>
    @endif
    <div style="position:relative; z-index:1;">
        <a href="/animals" style="color:#a8d878; font-size:13px; text-decoration:none; display:inline-block; margin-bottom:16px;">← Все животные</a>
        <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:44px; margin-bottom:12px;">{{ $animal->title }}</h1>
        <span style="background:{{ $animal->status_color }}30; color:{{ $animal->status_color }}; border:1px solid {{ $animal->status_color }}; padding:5px 18px; border-radius:20px; font-size:13px;">
            {{ $animal->status_label }}
        </span>
    </div>
</div>

<div style="background:#f8f6f0; padding:56px 0;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-md-5">
                @if($animal->image)
                <div style="position:sticky; top:90px;">
                    <img src="{{ Storage::url($animal->image) }}" class="img-fluid" style="border-radius:16px; box-shadow:0 8px 40px rgba(0,0,0,0.15); width:100%;">
                    @auth
                    <form action="{{ route('favorites.toggle', $animal->id) }}" method="POST" class="mt-3">
                        @csrf
                        @php $isFav = auth()->user()->favoriteAnimals->contains($animal->id); @endphp
                        <button type="submit" style="width:100%; background:{{ $isFav ? '#fee2e2' : '#eaf3de' }}; color:{{ $isFav ? '#991b1b' : '#1a3a0f' }}; border:1.5px solid {{ $isFav ? '#fca5a5' : '#97c459' }}; padding:12px; border-radius:10px; font-size:14px; cursor:pointer; transition:all 0.2s;">
                            {{ $isFav ? '❤️ Убрать из избранного' : '🤍 Добавить в избранное' }}
                        </button>
                    </form>
                    @endauth
                </div>
                @endif
            </div>

            <div class="col-md-7">
                <div style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.06); margin-bottom:24px;">
                    <h3 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:20px; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #eaf3de;">Об этом животном</h3>
                    <p style="color:#444; font-size:16px; line-height:1.9;">{{ $animal->description }}</p>
                </div>

                <div style="background:#fff; border-radius:16px; padding:24px; box-shadow:0 2px 16px rgba(0,0,0,0.06);">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                        <div style="background:#f8f6f0; border-radius:10px; padding:16px; text-align:center;">
                            <div style="font-size:11px; color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:6px;">Статус</div>
                            <div style="font-weight:500; color:{{ $animal->status_color }};">{{ $animal->status_label }}</div>
                        </div>
                        <div style="background:#f8f6f0; border-radius:10px; padding:16px; text-align:center;">
                            <div style="font-size:11px; color:#888; text-transform:uppercase; letter-spacing:1px; margin-bottom:6px;">Добавлено</div>
                            <div style="font-weight:500; color:#1a3a0f;">{{ $animal->created_at->format('d.m.Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection