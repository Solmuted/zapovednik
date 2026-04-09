@extends('layouts.app')
@section('content')

<style>
.event-section { background: #f8f6f0; }
body.dark .event-section { background: #0f1f09 !important; }
body.dark .event-card { background: #1a2e0f !important; }
body.dark .event-text { color: #8aaa6a !important; }
body.dark .event-title { color: #c8e89a !important; }
body.dark .event-divider { border-color: #2d5a1b !important; }
body.dark .photo-thumb { border-color: #2d5a1b !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:420px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.4), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div style="max-width:700px;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                <a href="/events" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">Мероприятия</a>
                <span style="color:rgba(255,255,255,0.4); font-size:13px;">›</span>
                <span style="color:#a8d878; font-size:13px;">День журавля</span>
            </div>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:42px; margin:0 0 12px; line-height:1.2;">
                🦢 «День журавля»
            </h1>
            <div style="color:rgba(255,255,255,0.7); font-size:14px;">📅 Создано: 19 июля 2016</div>
        </div>
    </div>
</div>

<div class="event-section" style="padding:64px 0 80px;">
    <div class="container" style="max-width:900px;">

        <div class="row g-5">

            {{-- ОСНОВНОЙ КОНТЕНТ --}}
            <div class="col-lg-8">
                <div class="event-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07);">

                    {{-- Заголовок статьи --}}
                    <h2 class="event-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:24px; margin-bottom:8px;">
                        Международный фестиваль «Летят журавли» — 2009
                    </h2>
                    <div style="font-size:12px; color:#888; margin-bottom:28px; display:flex; align-items:center; gap:8px;">
                        <span>📅 26 сентября 2009</span>
                        <span style="color:#ddd;">•</span>
                        <span>📍 с. Караменды, Наурзумский район</span>
                    </div>

                    <hr class="event-divider" style="border:none; border-top:1px solid #e8e0d0; margin-bottom:28px;">

                    {{-- Текст --}}
                    <div class="event-text" style="color:#444; font-size:15px; line-height:1.9;">

                        <p>26 сентября 2009 года в с. Караменды — административном центре Наурзумского района состоялся очередной Фестиваль журавля.</p>

                        <p>Данное мероприятие проходит в рамках Международного проекта UNEP/GEF/ICF/КЛОХ МСХ РК «Развитие миграционных маршрутов и водно-болотных угодий для сохранения Сибирского журавля и других водоплавающих птиц в Азии» в партнерстве с секретариатом Боннской конвенции, Ассоциацией сохранения биоразнообразия Казахстана (АСБК) и Региональным Экологическим Центром Центральной Азии (РЭЦЦА).</p>

                        <div style="background:#f0f7e8; border-left:4px solid #2d5a1b; padding:16px 20px; border-radius:0 8px 8px 0; margin:24px 0;">
                            <p style="margin:0; color:#1a3a0f; font-size:14px; font-style:italic; line-height:1.7;">
                                Основная цель фестиваля — повышение природоохранной активности и воспитание ответственного отношения подрастающего поколения Наурзумского района к проблемам охраны окружающей среды для устойчивого развития, сохранения биоразнообразия нашей страны, в том числе птиц, занесённых в Красную книгу Казахстана.
                            </p>
                        </div>

                        <p>Организаторами фестиваля выступают: отдел внутренней политики Наурзумского района, Наурзумский государственный природный заповедник, НПО «Тюльпан», Молодёжные общественные объединения «Ак ниет» и «Naurzum BioNet», Центральная районная детская библиотека.</p>

                        <p>Учёных всего мира волнует судьба ключевых орнитологических территорий — Наурзумская система озёр, системы озёр Тюнтюгур–Жаншура, Жарсор–Уркаш и Кулыколь–Талдыколь. В мае 2007 г. в Алматы прошла встреча представителей двадцати государств, подписавших специальный Меморандум о сохранении стерха. 7 мая 2009 г. все четыре озёрные системы были включены в Рамсарский список участков.</p>

                        <p>Проведение фестиваля Журавля в Казахстане стало доброй традицией:</p>

                        <div style="background:#f8f6f0; border-radius:12px; padding:20px 24px; margin:20px 0;">
                            <div style="display:grid; grid-template-columns:auto 1fr; gap:8px 16px; font-size:14px; color:#444;">
                                <strong style="color:#1a3a0f;">2006:</strong> <span>~2 000 школьников, включая участников из России</span>
                                <strong style="color:#1a3a0f;">2007:</strong> <span>Республиканский уровень — более 13 600 школьников из 10 районов</span>
                                <strong style="color:#1a3a0f;">2008:</strong> <span>Международный статус — более 14 000 детей</span>
                                <strong style="color:#1a3a0f;">2009:</strong> <span>~3 000 детей, отобраны лучшие номера для гала-концерта</span>
                            </div>
                        </div>

                        <p>Украшением фауны природы Костанайской области являются журавли. Просторы Северного Казахстана испокон веков служили путями миграции трёх видов: серый журавль, журавль-красавка и белый журавль (стерх).</p>

                        <p style="font-weight:500; color:#1a3a0f;">Сохраним эту традицию — пусть Белый журавль–стерх собирает своих друзей ещё многие и многие годы!</p>

                    </div>
                </div>
            </div>

            {{-- БОКОВАЯ ПАНЕЛЬ --}}
            <div class="col-lg-4">

                {{-- Инфо-карточка --}}
                <div class="event-card" style="background:#1a3a0f; border-radius:16px; padding:28px; margin-bottom:20px;">
                    <h4 style="font-family:'Playfair Display',serif; color:#a8d878; font-size:17px; margin-bottom:20px;">📋 О мероприятии</h4>
                    <div style="display:flex; flex-direction:column; gap:14px;">
                        <div>
                            <div style="font-size:11px; color:rgba(255,255,255,0.5); letter-spacing:1px; margin-bottom:4px;">СТАТУС</div>
                            <div style="color:#fff; font-size:14px;">🌍 Международный фестиваль</div>
                        </div>
                        <div>
                            <div style="font-size:11px; color:rgba(255,255,255,0.5); letter-spacing:1px; margin-bottom:4px;">ДАТА</div>
                            <div style="color:#fff; font-size:14px;">26 сентября 2009</div>
                        </div>
                        <div>
                            <div style="font-size:11px; color:rgba(255,255,255,0.5); letter-spacing:1px; margin-bottom:4px;">МЕСТО</div>
                            <div style="color:#fff; font-size:14px;">с. Караменды, Наурзумский район</div>
                        </div>
                        <div>
                            <div style="font-size:11px; color:rgba(255,255,255,0.5); letter-spacing:1px; margin-bottom:4px;">УЧАСТНИКИ</div>
                            <div style="color:#fff; font-size:14px;">~3 000 детей</div>
                        </div>
                        <div>
                            <div style="font-size:11px; color:rgba(255,255,255,0.5); letter-spacing:1px; margin-bottom:4px;">ПАРТНЁРЫ</div>
                            <div style="color:rgba(255,255,255,0.7); font-size:13px; line-height:1.6;">UNEP, GEF, ICF, АСБК, РЭЦЦА, Боннская конвенция</div>
                        </div>
                    </div>
                </div>

                {{-- Другие мероприятия --}}
                <div class="event-card" style="background:#fff; border-radius:16px; padding:24px; box-shadow:0 2px 16px rgba(0,0,0,0.07);">
                    <h4 class="event-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:16px; margin-bottom:16px;">Другие мероприятия</h4>
                    <a href="/events/marsh-parkov"
                       style="display:flex; align-items:center; gap:12px; text-decoration:none; padding:12px; border-radius:8px; transition:background 0.2s;"
                       onmouseover="this.style.background='#f0f7e8'" onmouseout="this.style.background='transparent'">
                        <span style="font-size:24px;">🌳</span>
                        <span class="event-title" style="color:#1a3a0f; font-size:14px; font-weight:500;">«Марш парков»</span>
                    </a>
                </div>

            </div>
        </div>

        {{-- ГАЛЕРЕЯ --}}
        <div style="margin-top:48px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <span style="font-size:11px; color:#4a7c2f; letter-spacing:3px; text-transform:uppercase;">Фотогалерея</span>
                <div style="flex:1; height:1px; background:#e8e0d0;"></div>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px,1fr)); gap:16px;">
                @for($i = 1; $i <= 7; $i++)
                <div class="photo-thumb" style="border-radius:12px; overflow:hidden; border:2px solid #e8e0d0; cursor:pointer; aspect-ratio:4/3;"
                     onclick="openGallery({{ $i - 1 }})">
                    <img src="/images/zhuravl_{{ $i }}.jpg" alt="Фото {{ $i }}"
                         style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                         onmouseover="this.style.transform='scale(1.05)'"
                         onmouseout="this.style.transform='scale(1)'"
                         onerror="this.parentElement.style.background='#1a3a0f'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;font-size:32px;\'>🦢</div>'">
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
    @for($i = 1; $i <= 7; $i++)
    '/images/zhuravl_{{ $i }}.jpg',
    @endfor
];
let galIdx = 0;

function openGallery(i) {
    galIdx = i;
    document.getElementById('gallery-lb').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    updateGallery();
}
function closeGallery() {
    document.getElementById('gallery-lb').style.display = 'none';
    document.body.style.overflow = '';
}
function changeGallery(dir) {
    galIdx = (galIdx + dir + galleryPhotos.length) % galleryPhotos.length;
    updateGallery();
}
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
