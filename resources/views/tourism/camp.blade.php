@extends('layouts.app')
@section('content')

<style>
.tourism-section { background: #f8f6f0; }
body.dark .tourism-section { background: #0f1f09 !important; }
body.dark .camp-card { background: #1a2e0f !important; }
body.dark .camp-title { color: #c8e89a !important; }
body.dark .camp-text { color: #8aaa6a !important; }
body.dark .camp-feature { background: #152e0c !important; }
body.dark .photo-thumb { border-color: #2d5a1b !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:380px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt="" style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:10px;">Туризм</p>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:42px; margin:0;">⛺ Экологический лагерь</h1>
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
                    <a href="/tourism/houses" class="nav-t-card">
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
                    <a href="/tourism/camp" class="nav-t-card nav-t-card-active">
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

            {{-- ОСНОВНОЙ ТЕКСТ --}}
            <div class="camp-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:28px;">

                <div style="display:flex; align-items:center; gap:16px; margin-bottom:28px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h2 class="camp-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:24px; margin:0;">Об экологическом лагере</h2>
                </div>

                <div class="camp-text" style="color:#444; font-size:15px; line-height:1.9;">
                    <p>Десять лет прошло с тех пор, как образовался экологический лагерь при Наурзумском заповеднике. Десять лет назад, ещё не было экологического отдела просвещения, несмотря на это, сотрудники заповедника делали первые шаги, разрабатывали программы, придумывали мероприятия.</p>

                    <p>С самого начала повезло — в 2000 году компания EXSOMOBILE профинансировала затраты на проведение эколагеря. Последующим спонсором стал Наурзумский районный акимат, а в 2008 году — на покупку палаток.</p>

                    <div style="background:#f0f7e8; border-left:4px solid #2d5a1b; padding:16px 20px; border-radius:0 8px 8px 0; margin:24px 0;">
                        <p style="margin:0; color:#1a3a0f; font-size:14px; font-style:italic; line-height:1.7;">
                            🦢 Символ эколагеря — Сибирский журавль (Стерх), очень редкий вид, занесённый в Красную книгу МСОП.
                        </p>
                    </div>

                    <p><strong>Цель лагеря:</strong> воспитание у детей бережного отношения к природе, получение навыков и знаний, необходимых во время нахождения в лесу.</p>

                    <p>Детский экологический лагерь рассчитан на 10–12 дней. В ходе его проведения ребята учатся проводить самостоятельные наблюдения, записывать и анализировать их, знакомятся с правилами поведения в лесу и основами выживания на природе.</p>

                    <p>По наблюдениям руководителей, работа в заповеднике оказывает сильнейшее влияние на личности ребят. Вернувшись из заповедника, дети проявляют куда больше самостоятельности и ответственности во всех делах.</p>
                </div>
            </div>

            {{-- ЗАДАЧИ ЛАГЕРЯ --}}
            <div class="camp-card" style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:28px;">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h3 class="camp-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:20px; margin:0;">Программа лагеря</h3>
                </div>
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(240px,1fr)); gap:16px;">
                    @foreach([
                        ['🔬', 'Исследовательские работы', 'Изучение родной природы, самостоятельные наблюдения'],
                        ['🏕️', 'Туристские навыки', 'Разведение костра, установка палатки, ориентирование'],
                        ['🩺', 'Первая помощь', 'Практические навыки оказания первой помощи'],
                        ['🦅', 'Экскурсии', 'Знакомство с растениями и животными заповедника'],
                        ['🎮', 'Экологические игры', 'Специальные игры чередуются с учебными мероприятиями'],
                        ['📰', 'СМИ', 'Освещение в «Костанайских новостях», ТВ «Казахстан-Костанай»'],
                    ] as [$icon, $title, $desc])
                    <div class="camp-feature" style="background:#f8f6f0; border-radius:12px; padding:20px;">
                        <div style="font-size:32px; margin-bottom:10px;">{{ $icon }}</div>
                        <div class="camp-title" style="font-size:14px; font-weight:600; color:#1a3a0f; margin-bottom:6px;">{{ $title }}</div>
                        <div class="camp-text" style="font-size:13px; color:#666; line-height:1.6;">{{ $desc }}</div>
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
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(190px,1fr)); gap:14px;">
                    @for($i = 1; $i <= 13; $i++)
                    <div class="photo-thumb" style="border-radius:12px; overflow:hidden; border:2px solid #e8e0d0; cursor:pointer; aspect-ratio:4/3;"
                         onclick="openGallery({{ $i - 1 }})">
                        <img src="/images/camp_{{ $i }}.jpg" alt="Фото {{ $i }}"
                             style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                             onmouseover="this.style.transform='scale(1.05)'"
                             onmouseout="this.style.transform='scale(1)'"
                             onerror="this.parentElement.style.background='#1a3a0f'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;font-size:32px;\'>⛺</div>'">
                    </div>
                    @endfor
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
const galleryPhotos = [
    @for($i = 1; $i <= 13; $i++)'/images/camp_{{ $i }}.jpg',@endfor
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
