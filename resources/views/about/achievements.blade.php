@extends('layouts.app')
@section('content')
<style>
.achievements-section { background: #f8f6f0; }
body.dark .achievements-section { background: #0f1f09 !important; }
body.dark .achievements-card { background: #1a2e0f !important; }
body.dark .achievements-title { color: #c8e89a !important; }
body.dark .achievements-text { color: #8aaa6a !important; }
body.dark .achievement-item { background: #152e0c !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:360px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <a href="/about" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">← О заповеднике</a>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">
                🏆 Достижения
            </h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">Наурзумский государственный природный заповедник</div>
        </div>
    </div>
</div>

<div class="achievements-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        {{-- ДОСТИЖЕНИЯ --}}
        <div class="achievements-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:32px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="achievements-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Международные признания</h2>
            </div>

            <div style="display:flex; flex-direction:column; gap:16px;">

                <div class="achievement-item" style="display:flex; gap:20px; padding:24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #1a3a0f; align-items:flex-start;">
                    <div style="background:#1a3a0f; color:#a8d878; font-weight:700; font-size:14px; padding:8px 16px; border-radius:20px; white-space:nowrap; flex-shrink:0;">2007</div>
                    <div>
                        <div class="achievements-title" style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">🦢 Сеть охраны белого журавля стерха</div>
                        <div class="achievements-text" style="font-size:14px; color:#555; line-height:1.7;">Наурзумская система озёр сертифицирована секретариатом Боннской конвенции в международную сеть по охране одного из редчайших видов — белого журавля стерха, номинирована в Рамсарский список.</div>
                    </div>
                </div>

                <div class="achievement-item" style="display:flex; gap:20px; padding:24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #2d6b1a; align-items:flex-start;">
                    <div style="background:#1a3a0f; color:#a8d878; font-weight:700; font-size:14px; padding:8px 16px; border-radius:20px; white-space:nowrap; flex-shrink:0;">2007</div>
                    <div>
                        <div class="achievements-title" style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">🦅 Ключевые орнитологические территории</div>
                        <div class="achievements-text" style="font-size:14px; color:#555; line-height:1.7;">Наурзумский заповедник включён в список ключевых орнитологических территорий Казахстана (КОТ).</div>
                    </div>
                </div>

                <div class="achievement-item" style="display:flex; gap:20px; padding:24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #4a7c2f; align-items:flex-start;">
                    <div style="background:#1a3a0f; color:#a8d878; font-weight:700; font-size:14px; padding:8px 16px; border-radius:20px; white-space:nowrap; flex-shrink:0;">2008</div>
                    <div>
                        <div class="achievements-title" style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">🌍 Всемирное наследие ЮНЕСКО</div>
                        <div class="achievements-text" style="font-size:14px; color:#555; line-height:1.7;">7 июля 2008 года в городе Квебек (Канада) Наурзумский заповедник был включён в список Всемирного культурного и природного наследия ЮНЕСКО.</div>
                    </div>
                </div>

                <div class="achievement-item" style="display:flex; gap:20px; padding:24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #1a3a0f; align-items:flex-start;">
                    <div style="background:#1a3a0f; color:#a8d878; font-weight:700; font-size:14px; padding:8px 16px; border-radius:20px; white-space:nowrap; flex-shrink:0;">2009</div>
                    <div>
                        <div class="achievements-title" style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">💧 Рамсарский список</div>
                        <div class="achievements-text" style="font-size:14px; color:#555; line-height:1.7;">12 июля 2009 года Наурзумская система озёр сертифицирована секретариатом Боннской конвенции в международную сеть по охране одного из редчайших видов — белого журавля стерха.</div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ГАЛЕРЕЯ --}}
        <div class="achievements-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07);">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <span style="font-size:11px; color:#4a7c2f; letter-spacing:3px; text-transform:uppercase;">Фотогалерея</span>
                <div style="flex:1; height:1px; background:#e8e0d0;"></div>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px,1fr)); gap:16px;">
                @foreach([
                    ['sterch.jpg',     'Белый журавль стерх'],
                    ['ornitologi.jpg', 'Орнитологи заповедника'],
                    ['unesko.jpg',     'ЮНЕСКО — Всемирное наследие'],
                    ['ramsar.jpg',     'Рамсарский список'],
                ] as [$file, $caption])
                <div style="border-radius:12px; overflow:hidden; border:2px solid #e8e0d0; cursor:pointer; aspect-ratio:4/3; position:relative;"
                     onclick="openGallery({{ $loop->index }})">
                    <img src="/images/{{ $file }}" alt="{{ $caption }}"
                         style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                         onmouseover="this.style.transform='scale(1.05)'"
                         onmouseout="this.style.transform='scale(1)'"
                         onerror="this.parentElement.style.background='#1a3a0f'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;font-size:32px;\'>🏆</div>'">
                    <div style="position:absolute; bottom:0; left:0; right:0; background:linear-gradient(transparent, rgba(0,0,0,0.6)); padding:12px; color:#fff; font-size:12px;">
                        {{ $caption }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

{{-- LIGHTBOX --}}
<div id="gallery-lb" onclick="closeGallery()"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.95); z-index:9999; align-items:center; justify-content:center; flex-direction:column;">
    <button onclick="event.stopPropagation(); closeGallery()"
            style="position:fixed; top:20px; right:24px; background:rgba(255,255,255,0.15); border:none; color:#fff; font-size:22px; cursor:pointer; width:44px; height:44px; border-radius:50%; z-index:10000;">✕</button>
    <div id="lb-counter" style="position:fixed; top:26px; left:50%; transform:translateX(-50%); color:rgba(255,255,255,0.6); font-size:14px; z-index:10000;"></div>
    <button onclick="event.stopPropagation(); changeGallery(-1)"
            style="position:fixed; left:16px; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.15); border:none; color:#fff; font-size:32px; cursor:pointer; width:52px; height:52px; border-radius:50%; z-index:10000;">‹</button>
    <img id="gallery-img" src="" onclick="event.stopPropagation()"
         style="max-width:88vw; max-height:85vh; object-fit:contain; border-radius:8px; transition:opacity 0.2s;">
    <button onclick="event.stopPropagation(); changeGallery(1)"
            style="position:fixed; right:16px; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.15); border:none; color:#fff; font-size:32px; cursor:pointer; width:52px; height:52px; border-radius:50%; z-index:10000;">›</button>
</div>

<script>
const galleryPhotos = [
    { src: '/images/sterch.jpg',     cap: 'Белый журавль стерх' },
    { src: '/images/ornitologi.jpg', cap: 'Орнитологи заповедника' },
    { src: '/images/unesko.jpg',     cap: 'ЮНЕСКО — Всемирное наследие' },
    { src: '/images/ramsar.jpg',     cap: 'Рамсарский список' },
];
let galIdx = 0;
function openGallery(i) { galIdx = i; document.getElementById('gallery-lb').style.display = 'flex'; document.body.style.overflow = 'hidden'; updateGallery(); }
function closeGallery() { document.getElementById('gallery-lb').style.display = 'none'; document.body.style.overflow = ''; }
function changeGallery(dir) { galIdx = (galIdx + dir + galleryPhotos.length) % galleryPhotos.length; updateGallery(); }
function updateGallery() {
    const img = document.getElementById('gallery-img');
    img.style.opacity = '0';
    setTimeout(() => { img.src = galleryPhotos[galIdx].src; img.style.opacity = '1'; }, 150);
    document.getElementById('lb-counter').textContent = (galIdx + 1) + ' / ' + galleryPhotos.length;
}
document.addEventListener('keydown', e => {
    if (document.getElementById('gallery-lb').style.display === 'flex') {
        if (e.key === 'Escape') closeGallery();
        if (e.key === 'ArrowRight') changeGallery(1);
        if (e.key === 'ArrowLeft') changeGallery(-1);
    }
});
</script>
@endsection
