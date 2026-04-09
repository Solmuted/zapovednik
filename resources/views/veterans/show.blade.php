@extends('layouts.app')
@section('content')

<style>
.veteran-show-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 32px rgba(0,0,0,0.1);
}
body.dark .veteran-show-card { background: #1a2e0f !important; }
body.dark .veteran-show-name { color: #c8e89a !important; }
body.dark .veteran-show-bio { color: #8aaa6a !important; }
body.dark .veteran-show-date { color: #6a9a4a !important; }
body.dark .veteran-show-back { color: #a8d878 !important; border-color: #2d5a1b !important; }
body.dark .veteran-show-section { background: #0f1f09 !important; }
body.dark .photo-caption { background: #152e0c !important; color: #8aaa6a !important; }
</style>

<div class="veteran-show-section" style="background:#f8f6f0; padding:60px 0 80px;">
    <div class="container" style="max-width:860px;">

        <a href="/veterans" class="veteran-show-back"
           style="display:inline-flex; align-items:center; gap:8px; color:#1a3a0f; text-decoration:none; font-size:14px; margin-bottom:32px; border:1.5px solid #c8bfaa; padding:8px 18px; border-radius:8px; transition:all 0.2s; background:#fff;"
           onmouseover="this.style.background='#1a3a0f';this.style.color='#fff';this.style.borderColor='#1a3a0f'"
           onmouseout="this.style.background='#fff';this.style.color='#1a3a0f';this.style.borderColor='#c8bfaa'">
            ← Назад к ветеранам
        </a>

        <div class="veteran-show-card">

               @if($veteran->image)
        <div style="position:relative; height:420px; overflow:hidden;">
            <img src="{{ Storage::url($veteran->image) }}" alt="{{ $veteran->name }}"
                 style="width:100%; height:100%; object-fit:cover; object-position:center top;">
                    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, transparent 40%, rgba(10,30,5,0.85));"></div>
                    <div style="position:absolute; bottom:0; left:0; right:0; padding:32px;">
                        <div class="veteran-show-date" style="font-size:12px; color:rgba(255,255,255,0.7); letter-spacing:2px; text-transform:uppercase; margin-bottom:8px;">
                            {{ $veteran->published_at?->format('d.m.Y') ?? $veteran->created_at->format('d.m.Y') }}
                        </div>
                        <h1 class="veteran-show-name" style="font-family:'Playfair Display',serif; color:#fff; font-size:32px; margin:0; line-height:1.3;">
                            {{ $veteran->name }}
                        </h1>
                    </div>
                </div>
            @else
                <div style="background:linear-gradient(135deg,#1a3a0f,#2d5a1b); height:220px; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:16px;">
                    <span style="font-size:72px;">🎖️</span>
                    <h1 class="veteran-show-name" style="font-family:'Playfair Display',serif; color:#fff; font-size:28px; margin:0; text-align:center; padding:0 24px;">
                        {{ $veteran->name }}
                    </h1>
                </div>
            @endif

            <div style="padding:40px;">

                @if(!$veteran->image)
                <div class="veteran-show-date" style="font-size:12px; color:#888; letter-spacing:2px; text-transform:uppercase; margin-bottom:24px;">
                    {{ $veteran->published_at?->format('d.m.Y') ?? $veteran->created_at->format('d.m.Y') }}
                </div>
                @endif

                <div style="display:flex; align-items:center; gap:16px; margin-bottom:32px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <span style="font-size:11px; color:#4a7c2f; letter-spacing:3px; text-transform:uppercase;">Биография</span>
                    <div style="flex:1; height:1px; background:#e8e0d0;"></div>
                </div>

                <div class="veteran-show-bio" style="color:#444; font-size:16px; line-height:2; white-space:pre-line;">{{ $veteran->biography }}</div>

                {{-- ГАЛЕРЕЯ --}}
                @if($veteran->photos->count() > 0)
                <div style="margin-top:40px;">
                    <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                        <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                        <span style="font-size:11px; color:#4a7c2f; letter-spacing:3px; text-transform:uppercase;">Фотогалерея</span>
                        <div style="flex:1; height:1px; background:#e8e0d0;"></div>
                    </div>
                    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:16px;">
                        @foreach($veteran->photos as $index => $photo)
                        <div style="border-radius:12px; overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,0.1); cursor:pointer; position:relative;"
                             onclick="openLightbox({{ $index }})">
                            <img src="{{ Storage::url($photo->image) }}" alt="{{ $photo->caption }}"
                                 style="width:100%; height:180px; object-fit:cover; display:block; transition:transform 0.3s;"
                                 onmouseover="this.parentElement.querySelector('.zoom-icon').style.opacity='1'; this.style.transform='scale(1.05)'"
                                 onmouseout="this.parentElement.querySelector('.zoom-icon').style.opacity='0'; this.style.transform='scale(1)'">
                            <div class="zoom-icon" style="position:absolute; inset:0; background:rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center; opacity:0; transition:opacity 0.2s;">
                                <span style="font-size:32px; color:#fff;">🔍</span>
                            </div>
                            @if($photo->caption)
                                <div class="photo-caption" style="padding:8px 12px; background:#f0ead6; font-size:12px; color:#666;">{{ $photo->caption }}</div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

{{-- LIGHTBOX --}}
<div id="lightbox" onclick="closeLightbox()"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.95); z-index:9999; align-items:center; justify-content:center; flex-direction:column;">

    <button onclick="event.stopPropagation(); closeLightbox()"
            style="position:fixed; top:20px; right:24px; background:rgba(255,255,255,0.15); border:none; color:#fff; font-size:22px; cursor:pointer; width:44px; height:44px; border-radius:50%; z-index:10000;"
            onmouseover="this.style.background='rgba(255,255,255,0.3)'"
            onmouseout="this.style.background='rgba(255,255,255,0.15)'">✕</button>

    <div id="lb-counter" style="position:fixed; top:26px; left:50%; transform:translateX(-50%); color:rgba(255,255,255,0.6); font-size:14px; z-index:10000;"></div>

    <button onclick="event.stopPropagation(); changePhoto(-1)"
            style="position:fixed; left:16px; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.15); border:none; color:#fff; font-size:32px; cursor:pointer; width:52px; height:52px; border-radius:50%; z-index:10000; transition:background 0.2s;"
            onmouseover="this.style.background='rgba(255,255,255,0.3)'"
            onmouseout="this.style.background='rgba(255,255,255,0.15)'">‹</button>

    <img id="lightbox-img" src="" alt="" onclick="event.stopPropagation()"
         style="max-width:88vw; max-height:82vh; object-fit:contain; border-radius:8px; transition:opacity 0.2s;">

    <button onclick="event.stopPropagation(); changePhoto(1)"
            style="position:fixed; right:16px; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.15); border:none; color:#fff; font-size:32px; cursor:pointer; width:52px; height:52px; border-radius:50%; z-index:10000; transition:background 0.2s;"
            onmouseover="this.style.background='rgba(255,255,255,0.3)'"
            onmouseout="this.style.background='rgba(255,255,255,0.15)'">›</button>

    <div id="lb-caption" style="color:rgba(255,255,255,0.6); font-size:14px; margin-top:14px; text-align:center; max-width:600px; padding:0 20px;"></div>

    <div id="lb-thumbs" style="position:fixed; bottom:16px; left:50%; transform:translateX(-50%); display:flex; gap:8px; z-index:10000; flex-wrap:wrap; justify-content:center; max-width:90vw;"></div>
</div>

<script>
const photos = [
    @foreach($veteran->photos as $photo)
    { src: '{{ Storage::url($photo->image) }}', caption: '{{ addslashes($photo->caption ?? '') }}' },
    @endforeach
];

let currentIndex = 0;

function openLightbox(index) {
    currentIndex = index;
    document.getElementById('lightbox').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    renderPhoto();
    renderThumbs();
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = '';
}

function changePhoto(dir) {
    currentIndex = (currentIndex + dir + photos.length) % photos.length;
    renderPhoto();
    renderThumbs();
}

function renderPhoto() {
    const img = document.getElementById('lightbox-img');
    img.style.opacity = '0';
    setTimeout(() => { img.src = photos[currentIndex].src; img.style.opacity = '1'; }, 150);
    document.getElementById('lb-caption').textContent = photos[currentIndex].caption || '';
    document.getElementById('lb-counter').textContent = (currentIndex + 1) + ' / ' + photos.length;
}

function renderThumbs() {
    const thumbs = document.getElementById('lb-thumbs');
    thumbs.innerHTML = photos.map((p, i) =>
        `<div onclick="event.stopPropagation(); openLightbox(${i})"
              style="width:${i===currentIndex?'42px':'34px'}; height:${i===currentIndex?'42px':'34px'}; border-radius:6px; overflow:hidden; border:2px solid ${i===currentIndex?'#fff':'rgba(255,255,255,0.3)'}; cursor:pointer; transition:all 0.2s; flex-shrink:0;">
            <img src="${p.src}" style="width:100%; height:100%; object-fit:cover;">
        </div>`
    ).join('');
}

document.addEventListener('keydown', e => {
    if (document.getElementById('lightbox').style.display === 'flex') {
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') changePhoto(1);
        if (e.key === 'ArrowLeft') changePhoto(-1);
    }
});
function openMainPhoto(src) {
    const img = document.getElementById('lightbox-img');
    document.getElementById('lb-counter').textContent = '';
    document.getElementById('lb-caption').textContent = '';
    document.getElementById('lb-thumbs').innerHTML = '';
    img.src = src;
    document.getElementById('lightbox').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
</script>

@endsection
