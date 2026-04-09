@extends('layouts.app')
@section('content')

{{-- HERO СЛАЙДЕР --}}
<div id="heroSlider" style="position:relative; min-height:60vh; overflow:hidden;">
    <div class="slides">
        <div class="slide active" style="background-image:url('/images/slide_00005.jpg');"></div>
        <div class="slide" style="background-image:url('/images/slide2.jpg');"></div>
        <div class="slide" style="background-image:url('/images/slide3.jpg');"></div>
    </div>
    <div style="position:absolute; inset:0; background:rgba(10,30,5,0.6); z-index:1;"></div>
    <div style="position:absolute; inset:0; z-index:2; display:flex; align-items:center; justify-content:center; text-align:center; padding:60px 20px;">
        <div>
            <p style="color:#a8d878; font-size:13px; letter-spacing:3px; text-transform:uppercase; margin-bottom:16px;">Добро пожаловать</p>
            <h1 style="font-family:'Playfair Display',serif; font-size:58px; color:#fff; font-weight:700; margin-bottom:16px; line-height:1.2;">Заповедник</h1>
            <p style="color:rgba(255,255,255,0.85); font-size:18px; max-width:540px; margin:0 auto 36px; line-height:1.7;">Уникальный уголок дикой природы</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="/animals" style="background:#fff; color:#1a3a0f; padding:13px 36px; border-radius:6px; text-decoration:none; font-size:15px; font-weight:500;">Животные</a>
                <a href="/news" style="border:1.5px solid rgba(255,255,255,0.6); color:#fff; padding:13px 36px; border-radius:6px; text-decoration:none; font-size:15px;">Новости</a>
            </div>
        </div>
    </div>
    <div style="position:absolute; bottom:24px; left:50%; transform:translateX(-50%); z-index:3; display:flex; gap:8px;" id="dots"></div>
</div>

<style>
.slide { position:absolute; inset:0; background-size:cover; background-position:center; opacity:0; transition:opacity 1.2s ease; }
.slide.active { opacity:1; }

body.dark [style*="background:#f0ead6"] {
    background: #111f08 !important;
}
</style>

<script>
const slides = document.querySelectorAll('.slide');
const dotsContainer = document.getElementById('dots');
let current = 0;

slides.forEach((_, i) => {
    const dot = document.createElement('div');
    dot.style.cssText = `width:8px;height:8px;border-radius:50%;background:${i===0?'#fff':'rgba(255,255,255,0.4)'};cursor:pointer;transition:background 0.3s;`;
    dot.onclick = () => goTo(i);
    dotsContainer.appendChild(dot);
});

function goTo(n) {
    slides[current].classList.remove('active');
    dotsContainer.children[current].style.background = 'rgba(255,255,255,0.4)';
    current = n;
    slides[current].classList.add('active');
    dotsContainer.children[current].style.background = '#fff';
}
setInterval(() => goTo((current + 1) % slides.length), 5000);
</script>

{{-- ИЛЛЮСТРАЦИИ-БАННЕРЫ --}}
<div style="background:#f0ead6; padding:32px 0 40px;">
    <div class="container">
        <div class="row g-3 justify-content-center">

            {{-- Природа заповедника --}}
            <div class="col-6 col-md-2">
                <a href="/nature/flora" style="text-decoration:none; display:block;">
                    <div style="border-radius:20px; overflow:hidden; position:relative; aspect-ratio:1/1; background:#7a9ab0; box-shadow:0 4px 16px rgba(0,0,0,0.1); transition:transform 0.25s, box-shadow 0.25s;"
                         onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 36px rgba(0,0,0,0.18)'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.1)'">
                        <img src="/images/priroda_zapovednika.png" alt="Природа"
                             style="width:100%; height:100%; object-fit:cover; display:block;">
                    </div>
                    <div style="text-align:center; margin-top:10px; font-size:13px; font-weight:600; color:#1a3a0f; letter-spacing:0.3px;">Природа</div>
                </a>
            </div>

            {{-- О заповеднике --}}
            <div class="col-6 col-md-2">
                <a href="/about/history" style="text-decoration:none; display:block;">
                    <div style="border-radius:20px; overflow:hidden; position:relative; aspect-ratio:1/1; background:#7a9ab0; box-shadow:0 4px 16px rgba(0,0,0,0.1); transition:transform 0.25s, box-shadow 0.25s;"
                         onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 36px rgba(0,0,0,0.18)'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.1)'">
                        <img src="/images/o_zapovednike.png" alt="Заповедник"
                             style="width:100%; height:100%; object-fit:cover; display:block;">
                    </div>
                    <div style="text-align:center; margin-top:10px; font-size:13px; font-weight:600; color:#1a3a0f; letter-spacing:0.3px;">Заповедник</div>
                </a>
            </div>

            {{-- Туризм --}}
            <div class="col-6 col-md-2">
                <a href="/tourism/routes" style="text-decoration:none; display:block;">
                    <div style="border-radius:20px; overflow:hidden; position:relative; aspect-ratio:1/1; background:#7a9ab0; box-shadow:0 4px 16px rgba(0,0,0,0.1); transition:transform 0.25s, box-shadow 0.25s;"
                         onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 36px rgba(0,0,0,0.18)'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.1)'">
                        <img src="/images/turizm.png" alt="Туризм"
                             style="width:100%; height:100%; object-fit:cover; display:block;">
                    </div>
                    <div style="text-align:center; margin-top:10px; font-size:13px; font-weight:600; color:#1a3a0f; letter-spacing:0.3px;">Туризм</div>
                </a>
            </div>

            {{-- Мероприятия --}}
            <div class="col-6 col-md-2">
                <a href="/events/marsh-parkov" style="text-decoration:none; display:block;">
                    <div style="border-radius:20px; overflow:hidden; position:relative; aspect-ratio:1/1; background:#7a9ab0; box-shadow:0 4px 16px rgba(0,0,0,0.1); transition:transform 0.25s, box-shadow 0.25s;"
                         onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 36px rgba(0,0,0,0.18)'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.1)'">
                        <img src="/images/meropriatia.png" alt="Мероприятия"
                             style="width:100%; height:100%; object-fit:cover; display:block;">
                    </div>
                    <div style="text-align:center; margin-top:10px; font-size:13px; font-weight:600; color:#1a3a0f; letter-spacing:0.3px;">Мероприятия</div>
                </a>
            </div>

            {{-- Галерея --}}
            <div class="col-6 col-md-2">
                <a href="/gallery" style="text-decoration:none; display:block;">
                    <div style="border-radius:20px; overflow:hidden; position:relative; aspect-ratio:1/1; background:#7a9ab0; box-shadow:0 4px 16px rgba(0,0,0,0.1); transition:transform 0.25s, box-shadow 0.25s;"
                         onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 36px rgba(0,0,0,0.18)'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.1)'">
                        <img src="/images/galerea.png" alt="Галерея"
                             style="width:100%; height:100%; object-fit:cover; display:block;">
                    </div>
                    <div style="text-align:center; margin-top:10px; font-size:13px; font-weight:600; color:#1a3a0f; letter-spacing:0.3px;">Галерея</div>
                </a>
            </div>

        </div>
    </div>
</div>

{{-- СЧЁТЧИКИ --}}
<div style="background:#1a3a0f; padding:40px 0;">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3">
                <div style="color:#a8d878; font-family:'Playfair Display',serif; font-size:48px; font-weight:700;" data-target="{{ \App\Models\Animal::count() }}">0</div>
                <div style="color:rgba(255,255,255,0.7); font-size:14px; margin-top:4px;">Животных</div>
            </div>
            <div class="col-6 col-md-3">
                <div style="color:#a8d878; font-family:'Playfair Display',serif; font-size:48px; font-weight:700;" data-target="120">0</div>
                <div style="color:rgba(255,255,255,0.7); font-size:14px; margin-top:4px;">Видов растений</div>
            </div>
            <div class="col-6 col-md-3">
                <div style="color:#a8d878; font-family:'Playfair Display',serif; font-size:48px; font-weight:700;" data-target="35">0</div>
                <div style="color:rgba(255,255,255,0.7); font-size:14px; margin-top:4px;">Лет работы</div>
            </div>
            <div class="col-6 col-md-3">
                <div style="color:#a8d878; font-family:'Playfair Display',serif; font-size:48px; font-weight:700;" data-target="5000">0</div>
                <div style="color:rgba(255,255,255,0.7); font-size:14px; margin-top:4px;">Гектаров</div>
            </div>
        </div>
    </div>
</div>

{{-- ПРЕИМУЩЕСТВА --}}
<div style="background:#fff; padding:64px 0;">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div style="padding:32px; border-radius:16px; background:#f8f6f0; height:100%;">
                    <div style="font-size:48px; margin-bottom:16px;">🌿</div>
                    <h4 style="font-family:'Playfair Display',serif; color:#1a3a0f; margin-bottom:12px;">Охрана природы</h4>
                    <p style="color:#666; font-size:14px; line-height:1.7;">Строгий режим охраны территории обеспечивает сохранность уникальных экосистем</p>
                </div>
            </div>
            <div class="col-md-4">
                <div style="padding:32px; border-radius:16px; background:#1a3a0f; height:100%;">
                    <div style="font-size:48px; margin-bottom:16px;">🔬</div>
                    <h4 style="font-family:'Playfair Display',serif; color:#a8d878; margin-bottom:12px;">Научные исследования</h4>
                    <p style="color:rgba(255,255,255,0.7); font-size:14px; line-height:1.7;">Учёные ведут непрерывный мониторинг животного и растительного мира</p>
                </div>
            </div>
            <div class="col-md-4">
                <div style="padding:32px; border-radius:16px; background:#f8f6f0; height:100%;">
                    <div style="font-size:48px; margin-bottom:16px;">🦅</div>
                    <h4 style="font-family:'Playfair Display',serif; color:#1a3a0f; margin-bottom:12px;">Редкие виды</h4>
                    <p style="color:#666; font-size:14px; line-height:1.7;">На территории заповедника обитают животные занесённые в Красную книгу</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ПОГОДА --}}
<div style="background:#fff; padding:32px 0;">
    <div class="container">
        <div style="background:#f0f7e8; border-radius:12px; padding:24px 32px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
            <div>
                <div style="font-size:13px; color:#4a7c2f; letter-spacing:1px; text-transform:uppercase; margin-bottom:4px;">Погода в заповеднике</div>
                <div id="weather-temp" style="font-family:'Playfair Display',serif; font-size:48px; color:#1a3a0f; font-weight:700;">--°</div>
                <div id="weather-desc" style="color:#666; font-size:14px;">Загрузка...</div>
            </div>
            <div id="weather-details" style="font-size:14px; color:#555; line-height:2;"></div>
        </div>
    </div>
</div>

<script>
fetch('https://api.open-meteo.com/v1/forecast?latitude=51.18&longitude=64.61&current=temperature_2m,relative_humidity_2m,wind_speed_10m,weather_code&timezone=Asia/Almaty')
    .then(r => r.json())
    .then(data => {
        const c = data.current;
        document.getElementById('weather-temp').textContent = Math.round(c.temperature_2m) + '°C';
        document.getElementById('weather-details').innerHTML =
            `💧 Влажность: ${c.relative_humidity_2m}%<br>
             💨 Ветер: ${Math.round(c.wind_speed_10m)} км/ч`;

        const codes = {0:'Ясно',1:'Преимущественно ясно',2:'Переменная облачность',3:'Пасмурно',45:'Туман',48:'Туман',51:'Лёгкий дождь',61:'Дождь',71:'Снег',80:'Ливень',95:'Гроза'};
        document.getElementById('weather-desc').textContent = codes[c.weather_code] || 'Переменная облачность';
    })
    .catch(() => {
        document.getElementById('weather-desc').textContent = 'Нет данных';
    });
</script>

<script>
document.querySelectorAll('[data-target]').forEach(el => {
    const target = +el.dataset.target;
    const step = Math.ceil(target / 60);
    let current = 0;
    const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current.toLocaleString();
        if (current >= target) clearInterval(timer);
    }, 20);
});
</script>

{{-- ЖИВОТНЫЕ --}}
<div style="background:#f8f6f0; padding:80px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <p style="color:#4a7c2f; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Наши обитатели</p>
            <h2 class="section-title">Животные заповедника</h2>
            <div class="divider mx-auto"></div>
            <p class="section-subtitle">Познакомьтесь с удивительными животными нашего заповедника</p>
        </div>
        <div class="row g-4">
            @forelse($popularAnimals as $animal)
            <div class="col-md-3">
                <div class="animal-card" style="cursor:pointer;" onclick="location.href='/animals/{{ $animal->id }}'">
                    @if($animal->image)
                        <img src="{{ Storage::url($animal->image) }}" alt="{{ $animal->title }}">
                    @else
                        <div class="no-photo">🐾</div>
                    @endif
                    <div class="card-body">
                        <span style="display:inline-block; background:{{ $animal->status_color }}20; color:{{ $animal->status_color }}; border:1px solid {{ $animal->status_color }}; padding:2px 10px; border-radius:20px; font-size:11px; margin-bottom:8px;">
                            {{ $animal->status_label }}
                        </span>
                        <h5 class="card-title mb-2">{{ $animal->title }}</h5>
                        <p class="card-text mb-3">{{ Str::limit($animal->description, 80) }}</p>
                        <a href="/animals/{{ $animal->id }}" class="btn-green">Подробнее →</a>
                    </div>
                </div>
            </div>
            @empty
                <p class="text-muted text-center w-100">Животные пока не добавлены</p>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="/animals" class="btn-outline-green" style="padding:12px 36px; font-size:15px;">Смотреть всех животных →</a>
        </div>
    </div>
</div>

{{-- НОВОСТИ --}}
<div style="background:#fff; padding:72px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Новости заповедника</h2>
            <div class="divider mx-auto"></div>
        </div>
        <div class="row g-4">
            @forelse($latestNews as $item)
            <div class="col-md-4">
                <div class="news-card">
                    @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}">
                    @endif
                    <div class="body">
                        <div class="date">{{ $item->created_at->format('d.m.Y') }}</div>
                        <div class="title">{{ $item->title }}</div>
                        <div class="text">{{ Str::limit(strip_tags($item->content), 100) }}</div>
                        <a href="/news/{{ $item->id }}" class="btn-outline-green">Читать</a>
                    </div>
                </div>
            </div>
            @empty
                <p class="text-muted text-center">Новости пока не добавлены</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
