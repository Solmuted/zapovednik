@extends('layouts.app')
@section('content')

<style>
.tourism-section { background: #f8f6f0; }
body.dark .tourism-section { background: #0f1f09 !important; }
body.dark .house-card { background: #1a2e0f !important; }
body.dark .house-title { color: #c8e89a !important; }
body.dark .house-text { color: #8aaa6a !important; }
body.dark .photo-thumb { border-color: #2d5a1b !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:380px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt="" style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:10px;">Туризм</p>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:42px; margin:0;">🏡 Гостевые дома</h1>
            <p style="color:rgba(255,255,255,0.7); font-size:14px; margin-top:8px;">📅 Создано: 19 июля 2016</p>
        </div>
    </div>
</div>

<div class="tourism-section" style="padding:56px 0 80px;">
    <div class="container">

        {{-- НАВИГАЦИЯ --}}
        <style>
        .nav-t-card { background:#fff; border-radius:16px; padding:20px 12px; text-align:center; text-decoration:none; display:block; box-shadow:0 2px 12px rgba(0,0,0,0.07); transition:transform 0.2s; }
        .nav-t-card:hover { transform:translateY(-4px); }
        .nav-t-card-active { background:#f0f7e8 !important; border:1.5px solid #2d5a1b; }
        .nav-t-label { font-size:12px; font-weight:600; color:#1a3a0f; }
        body.dark .nav-t-card { background:#1a2e0f !important; box-shadow:0 2px 12px rgba(0,0,0,0.3) !important; }
        body.dark .nav-t-card-active { background:#152e0c !important; border-color:#a8d878 !important; }
        body.dark .nav-t-label { color:#c8e89a !important; }
        </style>

        <div class="row g-3 justify-content-center mb-5">
            <div class="col-6 col-md-3">
                <a href="/tourism/houses" class="nav-t-card nav-t-card-active">
                    <div style="font-size:40px; margin-bottom:8px;">🏡</div>
                    <div class="nav-t-label">Гостевые дома</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/routes" class="nav-t-card">
                    <div style="font-size:40px; margin-bottom:8px;">🗺️</div>
                    <div class="nav-t-label">Эко маршруты</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/camp" class="nav-t-card">
                    <div style="font-size:40px; margin-bottom:8px;">⛺</div>
                    <div class="nav-t-label">Эко лагерь</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/rules" class="nav-t-card">
                    <div style="font-size:40px; margin-bottom:8px;">📋</div>
                    <div class="nav-t-label">Правила и тарифы</div>
                </a>
            </div>
        </div>

        <div style="max-width:900px; margin:0 auto;">

            {{-- Гостевой дом --}}
            <div class="house-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:28px;">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h2 class="house-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:24px; margin:0;">🏡 Гостевой дом</h2>
                </div>
                <p class="house-text" style="color:#555; font-size:15px; line-height:1.9; margin-bottom:24px;">Уютный гостевой дом для размещения туристов и гостей заповедника. Все условия для комфортного отдыха в окружении дикой природы.</p>

                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(190px,1fr)); gap:14px; margin-bottom:0;">
                    @for($i = 1; $i <= 4; $i++)
                    <div class="photo-thumb" style="border-radius:12px; overflow:hidden; border:2px solid #e8e0d0; cursor:pointer; aspect-ratio:4/3;"
                         onclick="openGallery({{ $i - 1 }}, 'house')">
                        <img src="/images/house_{{ $i }}.jpg" alt="Фото {{ $i }}"
                             style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                             onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                             onerror="this.parentElement.style.background='#1a3a0f'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;font-size:32px;\'>🏡</div>'">
                    </div>
                    @endfor
                </div>
            </div>

            {{-- Гостевой дом Инспектора --}}
            <div class="house-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:28px;">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h2 class="house-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:24px; margin:0;">🏠 Гостевой дом «Инспектора»</h2>
                </div>
                <p class="house-text" style="color:#555; font-size:15px; line-height:1.9; margin-bottom:24px;">Небольшой уютный домик для небольших групп или семей, расположенный на территории заповедника.</p>

                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(190px,1fr)); gap:14px;">
                    @for($i = 1; $i <= 6; $i++)
                    <div class="photo-thumb" style="border-radius:12px; overflow:hidden; border:2px solid #e8e0d0; cursor:pointer; aspect-ratio:4/3;"
                         onclick="openGallery({{ $i - 1 }}, 'inspector')">
                        <img src="/images/inspector_{{ $i }}.jpg" alt="Фото {{ $i }}"
                             style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                             onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                             onerror="this.parentElement.style.background='#1a3a0f'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;font-size:32px;\'>🏠</div>'">
                    </div>
                    @endfor
                </div>
            </div>

            {{-- Баня --}}
            <div class="house-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:28px;">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h2 class="house-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:24px; margin:0;">🔥 Баня</h2>
                </div>
                <p class="house-text" style="color:#555; font-size:15px; line-height:1.9; margin-bottom:24px;">Традиционная русская баня на территории заповедника. Доступна для гостей по предварительному заказу.</p>

                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(190px,1fr)); gap:14px;">
                    @for($i = 1; $i <= 5; $i++)
                    <div class="photo-thumb" style="border-radius:12px; overflow:hidden; border:2px solid #e8e0d0; cursor:pointer; aspect-ratio:4/3;"
                         onclick="openGallery({{ $i - 1 }}, 'banya')">
                        <img src="/images/banya_{{ $i }}.jpg" alt="Баня фото {{ $i }}"
                             style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                             onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"
                             onerror="this.parentElement.style.background='#1a3a0f'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;font-size:32px;\'>🔥</div>'">
                    </div>
                    @endfor
                </div>
            </div>

            {{-- БРОНИРОВАНИЕ --}}
            <div style="background:#f0f7e8; border-radius:16px; padding:32px; text-align:center; border:1.5px solid #b7e08f;">
                <h3 class="house-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin-bottom:12px;">Забронировать проживание</h3>
                <p class="house-text" style="color:#555; font-size:14px; margin-bottom:24px;">Свяжитесь с нами для уточнения наличия и стоимости</p>
                <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
                    <a href="tel:87145421141" style="background:#1a3a0f; color:#fff; padding:12px 24px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500;">📞 8(714-54)21-1-41</a>
                    <a href="/tourism/rules" style="border:1.5px solid #1a3a0f; color:#1a3a0f; padding:12px 24px; border-radius:8px; text-decoration:none; font-size:14px;">📋 Тарифы</a>
                </div>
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
let housePhotos = [];
@for($i = 1; $i <= 4; $i++)
const house{{ $i }} = '/images/house_{{ $i }}.jpg';
@endfor
@for($i = 1; $i <= 6; $i++)
const inspector{{ $i }} = '/images/inspector_{{ $i }}.jpg';
@endfor

const allHouse = [@for($i = 1; $i <=4 ; $i++)'/images/house_{{ $i }}.jpg',@endfor];
const allInspector = [@for($i = 1; $i <= 6; $i++)'/images/inspector_{{ $i }}.jpg',@endfor];
const allBanya = [@for($i = 1; $i <= 5; $i++)'/images/banya_{{ $i }}.jpg',@endfor];

let galIdx = 0;
function openGallery(i, type) {
    housePhotos = type === 'house' ? allHouse : type === 'inspector' ? allInspector : allBanya;
    galIdx = i;
    document.getElementById('gallery-lb').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    updateGallery();
}
function closeGallery() { document.getElementById('gallery-lb').style.display = 'none'; document.body.style.overflow = ''; }
function changeGallery(dir) { galIdx = (galIdx + dir + housePhotos.length) % housePhotos.length; updateGallery(); }
function updateGallery() {
    const img = document.getElementById('gallery-img');
    img.style.opacity = '0';
    setTimeout(() => { img.src = housePhotos[galIdx]; img.style.opacity = '1'; }, 150);
    document.getElementById('lb-counter').textContent = (galIdx + 1) + ' / ' + housePhotos.length;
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
