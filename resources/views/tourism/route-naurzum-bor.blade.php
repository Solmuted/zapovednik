@extends('layouts.app')
@section('content')

<style>
.route-section { background: #f8f6f0; }
body.dark .route-section { background: #0f1f09 !important; }
body.dark .route-card { background: #1a2e0f !important; }
body.dark .route-title { color: #c8e89a !important; }
body.dark .route-text { color: #8aaa6a !important; }
body.dark .stop-item { background: #152e0c !important; }
body.dark .photo-thumb { border-color: #2d5a1b !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:360px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <a href="/tourism/routes" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">← Эко маршруты</a>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">
                🌲 Экскурсионный маршрут «Наурзумский бор»
            </h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">📅 06 сентября 2020</div>
        </div>
    </div>
</div>

<div class="route-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        <div class="route-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:28px;">

            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="route-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">О маршруте</h2>
            </div>

            <div class="route-text" style="color:#444; font-size:15px; line-height:1.9; margin-bottom:28px;">
                <p>Экскурсионный маршрут «Наурзумский бор» протяжённостью <strong>35 км</strong> проходит по дороге общего пользования. Время одной экскурсии — <strong>3 часа 50 мин.</strong></p>
            </div>

            {{-- Инфо блок --}}
            <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:16px; margin-bottom:32px;">
                <div style="background:#f0f7e8; border-radius:12px; padding:18px; text-align:center;">
                    <div style="font-size:28px; margin-bottom:8px;">📏</div>
                    <div class="route-title" style="font-size:13px; font-weight:600; color:#1a3a0f; margin-bottom:4px;">Протяжённость</div>
                    <div class="route-text" style="font-size:14px; color:#555; font-weight:600;">35 км</div>
                </div>
                <div style="background:#f0f7e8; border-radius:12px; padding:18px; text-align:center;">
                    <div style="font-size:28px; margin-bottom:8px;">⏱️</div>
                    <div class="route-title" style="font-size:13px; font-weight:600; color:#1a3a0f; margin-bottom:4px;">Время</div>
                    <div class="route-text" style="font-size:14px; color:#555; font-weight:600;">3 ч 50 мин</div>
                </div>
                <div style="background:#f0f7e8; border-radius:12px; padding:18px; text-align:center;">
                    <div style="font-size:28px; margin-bottom:8px;">🚗</div>
                    <div class="route-title" style="font-size:13px; font-weight:600; color:#1a3a0f; margin-bottom:4px;">Тип</div>
                    <div class="route-text" style="font-size:14px; color:#555; font-weight:600;">Автомобильный</div>
                </div>
            </div>

            {{-- Остановки --}}
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h3 class="route-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:18px; margin:0;">Регламентированные остановки</h3>
            </div>

            <div style="display:flex; flex-direction:column; gap:10px;">
                @foreach([
                    ['1', 'Панорама заповедника'],
                    ['2', 'Песчано-ковыльная степь Озера Аксуат'],
                    ['3', 'Наурзумский бор, Дача'],
                ] as [$num, $stop])
                <div class="stop-item" style="display:flex; align-items:center; gap:16px; padding:14px 20px; background:#f8f6f0; border-radius:10px;">
                    <div style="width:32px; height:32px; background:#1a3a0f; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0; color:#a8d878; font-size:14px; font-weight:600;">{{ $num }}</div>
                    <span class="route-text" style="color:#333; font-size:14px; font-weight:500;">{{ $stop }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ГАЛЕРЕЯ --}}
        <div>
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <span style="font-size:11px; color:#4a7c2f; letter-spacing:3px; text-transform:uppercase;">Фотогалерея</span>
                <div style="flex:1; height:1px; background:#e8e0d0;"></div>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px,1fr)); gap:16px;">
                @for($i = 1; $i <= 5; $i++)
                <div class="photo-thumb" style="border-radius:12px; overflow:hidden; border:2px solid #e8e0d0; cursor:pointer; aspect-ratio:4/3;"
                     onclick="openGallery({{ $i - 1 }})">
                    <img src="/images/naurzum-bor-0{{ $i }}.jpg" alt="Фото {{ $i }}"
                         style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                         onmouseover="this.style.transform='scale(1.05)'"
                         onmouseout="this.style.transform='scale(1)'"
                         onerror="this.parentElement.style.background='#1a3a0f'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;font-size:32px;\'>🌲</div>'">
                </div>
                @endfor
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
    @for($i = 1; $i <= 5; $i++)'/images/naurzum-bor-0{{ $i }}.jpg',@endfor
];
let galIdx = 0;
function openGallery(i) { galIdx = i; document.getElementById('gallery-lb').style.display = 'flex'; document.body.style.overflow = 'hidden'; updateGallery(); }
function closeGallery() { document.getElementById('gallery-lb').style.display = 'none'; document.body.style.overflow = ''; }
function changeGallery(dir) { galIdx = (galIdx + dir + galleryPhotos.length) % galleryPhotos.length; updateGallery(); }
function updateGallery() {
    const img = document.getElementById('gallery-img');
    img.style.opacity = '0';
    setTimeout(() => { img.src = galleryPhotos[galIdx]; img.style.opacity = '1'; }, 150);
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
