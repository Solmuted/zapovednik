@extends('layouts.app')
@section('content')

<div style="background:#1a3a0f; padding:48px 0 32px; text-align:center;">
    <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px;">{{ $news->title }}</h1>
    <div style="width:60px; height:3px; background:#a8d878; margin:12px auto 0;"></div>
</div>

<div style="background:#f8f6f0; padding:48px 0;">
    <div class="container">
        <a href="/news" class="btn-outline-green mb-4 d-inline-block">← Назад</a>

        @if($news->image)
            <img src="{{ Storage::url($news->image) }}" class="img-fluid rounded mb-4 w-100"
                style="max-height:400px; object-fit:cover;">
        @endif

        <p style="color:#999; font-size:13px; margin-bottom:24px;">
            {{ ($news->published_at ?? $news->created_at)->format('d.m.Y') }}
        </p>

        <div style="font-size:16px; color:#444; line-height:1.9;">
            {!! nl2br(e($news->content)) !!}
        </div>

        {{-- Видео ссылки --}}
        @if($news->videos && count($news->videos))
            @foreach($news->videos as $videoUrl)
                @php
                    preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $videoUrl, $m);
                    $videoId = $m[1] ?? null;
                @endphp
                @if($videoId)
                    <div style="position:relative; padding-bottom:56.25%; height:0; margin:32px 0; border-radius:12px; overflow:hidden;">
                        <iframe src="https://www.youtube.com/embed/{{ $videoId }}"
                            style="position:absolute; top:0; left:0; width:100%; height:100%;"
                            frameborder="0" allowfullscreen></iframe>
                    </div>
                @else
                    <div style="margin:24px 0;">
                        <a href="{{ $videoUrl }}" target="_blank" style="color:#2d5a1b;">🎬 {{ $videoUrl }}</a>
                    </div>
                @endif
            @endforeach
        @endif

        {{-- Видео файлы с компьютера --}}
        @if($news->video_files && count($news->video_files))
            @foreach($news->video_files as $vf)
                <div style="margin:24px 0;">
                    <video src="{{ Storage::url($vf['path']) }}" controls
                        style="width:100%; border-radius:12px; max-height:480px;"></video>
                </div>
            @endforeach
        @elseif($news->video_file)
            <div style="margin:32px 0;">
                <video src="{{ Storage::url($news->video_file) }}" controls
                    style="width:100%; border-radius:12px; max-height:480px;"></video>
            </div>
        @endif

        {{-- Галерея --}}
        @if($news->gallery && count($news->gallery))
            <div style="margin:32px 0; display:flex; gap:10px; flex-wrap:wrap;">
                @foreach($news->gallery as $photo)
                    <img src="{{ Storage::url($photo) }}"
                        onclick="openLightbox('{{ Storage::url($photo) }}')"
                        style="width:150px; height:110px; object-fit:cover; border-radius:8px;
                               cursor:pointer; transition:opacity 0.2s;"
                        onmouseover="this.style.opacity='0.8'"
                        onmouseout="this.style.opacity='1'">
                @endforeach
            </div>
        @endif

        {{-- Файлы --}}
        @if($news->files && count($news->files))
            <div style="margin:24px 0;">
                <h6 style="color:#1a3a0f; margin-bottom:10px;">Прикреплённые файлы:</h6>
                @foreach($news->files as $file)
                    <a href="{{ Storage::url($file['path']) }}" target="_blank"
                        style="display:inline-flex; align-items:center; gap:6px; margin:4px 8px 4px 0;
                               padding:6px 14px; background:#fff; border:1px solid #dde8dd;
                               border-radius:8px; color:#2d5a1b; font-size:13px; text-decoration:none;">
                        {{ $file['ext'] === 'pdf' ? '📄' : '📝' }} {{ $file['name'] }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- КОММЕНТАРИИ --}}
        <div class="mt-5">
            <h4 style="font-family:'Playfair Display',serif; color:#1a3a0f; margin-bottom:20px;">
                Комментарии ({{ $comments->count() }})
            </h4>

            @auth
            <form action="{{ route('comments.store', $news->id) }}" method="POST" class="mb-4">
                @csrf
                <textarea name="body" rows="3" class="form-control mb-2"
                    placeholder="Напишите комментарий..."
                    style="border-radius:8px; border:1px solid #ddd; font-size:14px;"></textarea>
                @error('body')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                <button class="btn-green">Отправить</button>
            </form>
            @else
            <p style="color:#666; font-size:14px; margin-bottom:24px;">
                <a href="/login" style="color:#2d5a1b;">Войдите</a>, чтобы оставить комментарий
            </p>
            @endauth

            @forelse($comments as $comment)
            <div style="background:#fff; border-radius:10px; padding:16px 20px; margin-bottom:12px; box-shadow:0 1px 6px rgba(0,0,0,0.06);">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <span style="font-weight:500; font-size:14px; color:#1a3a0f;">{{ $comment->user->name }}</span>
                        <span style="font-size:12px; color:#999; margin-left:8px;">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    @if(auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->role === 'admin'))
                    <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                        @csrf @method('DELETE')
                        <button style="background:none; border:none; color:#ef4444; font-size:12px; cursor:pointer;">Удалить</button>
                    </form>
                    @endif
                </div>
                <p style="margin:0; font-size:14px; color:#444; line-height:1.6;">{{ $comment->body }}</p>
            </div>
            @empty
            <p style="color:#999; font-size:14px;">Пока нет комментариев. Будьте первым!</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Лайтбокс --}}
<div id="lightbox" onclick="closeLightbox()"
    style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh;
           background:rgba(0,0,0,0.95); z-index:99999; cursor:zoom-out;
           align-items:center; justify-content:center;">
    <img id="lightbox-img"
        style="max-width:95vw; max-height:95vh; width:auto; height:auto; object-fit:contain;">
</div>

<script>
function openLightbox(src) {
    const lb = document.getElementById('lightbox');
    const img = document.getElementById('lightbox-img');
    img.src = '';
    img.src = src;
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>

@endsection
