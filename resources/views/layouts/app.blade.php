<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <meta name="description" content="@yield('meta_description', 'Заповедник — уникальный уголок дикой природы. Каталог животных, новости и галерея.')">
	<meta name="keywords" content="@yield('meta_keywords', 'заповедник, животные, природа, экология')">
	<meta property="og:title" content="@yield('title', 'Заповедник')">
	<meta property="og:description" content="@yield('meta_description', 'Заповедник — уникальный уголок дикой природы')">
	<meta property="og:type" content="website">
	<title>@yield('title', 'Заповедник')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-dark: #1a3a0f;
            --green-mid: #2d5a1b;
            --green-light: #4a7c2f;
            --green-pale: #eaf3de;
            --earth: #8b6914;
        }
        body { font-family: 'Inter', sans-serif; background: #ede8df; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }

        .navbar {
            background: rgba(20, 45, 10, 0.85) !important;
            backdrop-filter: blur(8px);
            padding: 16px 0;
            transition: background 0.3s;
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: #fff !important;
            letter-spacing: 1px;
        }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-size: 14px; letter-spacing: 0.5px; }
        .nav-link:hover { color: #a8d878 !important; }
        .btn-nav {
            border: 1px solid rgba(255,255,255,0.4);
            color: #fff;
            padding: 6px 18px;
            border-radius: 4px;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-nav:hover { background: rgba(255,255,255,0.15); color: #fff; }

        .section-title {
            font-size: 32px;
            color: var(--green-dark);
            margin-bottom: 8px;
        }
        .section-subtitle {
            color: #666;
            font-size: 15px;
            margin-bottom: 36px;
        }
        .divider {
            width: 60px;
            height: 3px;
            background: var(--green-light);
            margin: 12px 0 20px;
        }

        .animal-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            background: #fff;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        .animal-card:hover { transform: translateY(-6px); box-shadow: 0 12px 32px rgba(0,0,0,0.15); }
        .animal-card img { height: 220px; object-fit: cover; width: 100%; }
        .animal-card .no-photo {
            height: 220px;
            background: linear-gradient(135deg, #2d5a1b, #4a7c2f);
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.6); font-size: 14px;
        }
        .animal-card .card-body { padding: 20px; }
        .animal-card .card-title { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--green-dark); }
        .animal-card .card-text { color: #666; font-size: 14px; line-height: 1.6; }
        .btn-green {
            background: var(--green-mid);
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.2s;
        }
        .btn-green:hover { background: var(--green-dark); color: #fff; }
        .btn-outline-green {
            border: 1.5px solid var(--green-mid);
            color: var(--green-mid);
            padding: 7px 20px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-outline-green:hover { background: var(--green-mid); color: #fff; }

        .news-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            transition: transform 0.3s;
            height: 100%;
        }
        .news-card:hover { transform: translateY(-4px); }
        .news-card img { height: 180px; object-fit: cover; width: 100%; }
        .news-card .body { padding: 20px; }
        .news-card .date { font-size: 12px; color: var(--green-light); margin-bottom: 8px; }
        .news-card .title { font-family: 'Playfair Display', serif; font-size: 17px; color: var(--green-dark); margin-bottom: 10px; }
        .news-card .text { font-size: 13px; color: #777; line-height: 1.6; margin-bottom: 14px; }

        .alert-success { background: var(--green-pale); border: 1px solid #97c459; color: var(--green-dark); border-radius: 8px; }
		
	   body.dark {
    background: #0f1f09 !important;
    color: #d4e8b8 !important;
}
body.dark .navbar {
    background: rgba(5, 15, 3, 0.95) !important;
}
body.dark .animal-card,
body.dark .news-card {
    background: #1a2e0f !important;
    box-shadow: 0 2px 12px rgba(0,0,0,0.4) !important;
}
body.dark .animal-card .card-title {
    color: #c8e89a !important;
}
body.dark .animal-card .card-text,
body.dark .news-card .text {
    color: #8aac6a !important;
}
body.dark .animal-card .no-photo {
    background: linear-gradient(135deg, #0f1f09, #1a3a0f) !important;
}
body.dark .section-title {
    color: #c8e89a !important;
}
body.dark .section-subtitle {
    color: #7a9e5a !important;
}
body.dark h1, body.dark h2, body.dark h3, body.dark h4 {
    color: #c8e89a !important;
}
body.dark p {
    color: #8aac6a !important;
}
body.dark footer {
    background: #080f05 !important;
}
body.dark .news-card .title {
    color: #c8e89a !important;
}
body.dark .news-card .date {
    color: #6a9e4a !important;
}
body.dark [style*="background:#fff"],
body.dark [style*="background: #fff"],
body.dark [style*="background:#f8f6f0"],
body.dark [style*="background: #f8f6f0"] {
    background: #1a2e0f !important;
}
body.dark [style*="color:#444"],
body.dark [style*="color: #444"],
body.dark [style*="color:#666"],
body.dark [style*="color: #666"],
body.dark [style*="color:#555"],
body.dark [style*="color: #555"] {
    color: #8aac6a !important;
}
body.dark [style*="color:#1a3a0f"],
body.dark [style*="color: #1a3a0f"] {
    color: #c8e89a !important;
}
body.dark [style*="background:#f8f6f0"],
body.dark [style*="background: #f8f6f0"] {
    background: #111f08 !important;
}
body.dark .btn-outline-green {
    border-color: #4a7c2f !important;
    color: #a8d878 !important;
}
body.dark .btn-outline-green:hover {
    background: #2d5a1b !important;
    color: #fff !important;
}
body.dark [style*="background:#eaf3de"],
body.dark [style*="background: #eaf3de"] {
    background: #1a3a0f !important;
}
body.dark [style*="color:#999"],
body.dark [style*="color: #999"],
body.dark [style*="color:#888"],
body.dark [style*="color: #888"],
body.dark [style*="color:#777"],
body.dark [style*="color: #777"] {
    color: #6a8a4a !important;
}
body.dark .form-control {
    background: #1a2e0f !important;
    border-color: #2d5a1b !important;
    color: #c8e89a !important;
}
body.dark .alert-success {
    background: #1a3a0f !important;
    color: #a8d878 !important;
}
.dropdown-menu {
    background: #1a3a0f;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    padding: 6px;
    margin-top: 8px;
    min-width: 200px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
}
.dropdown-item {
    color: rgba(255,255,255,0.8) !important;
    font-size: 13px;
    border-radius: 6px;
    padding: 8px 12px;
    transition: all 0.2s;
}
.dropdown-item:hover {
    background: rgba(168,216,120,0.2) !important;
    color: #a8d878 !important;
}
.dropdown-divider { border-color: rgba(255,255,255,0.1); margin: 4px 0; }
body.dark .dropdown-menu { background: #080f05; border-color: #2d5a1b; }
		
        footer { background: var(--green-dark); color: rgba(255,255,255,0.7); padding: 32px 0; margin-top: 64px; }
        footer .brand { font-family: 'Playfair Display', serif; color: #fff; font-size: 20px; margin-bottom: 8px; }
        footer p { font-size: 13px; margin: 0; }

        /* Смягчение светлой темы */
body:not(.dark) .animal-card,
body:not(.dark) .news-card {
    background: #e8e2d8 !important;
}
body:not(.dark) [style*="background:#fff"],
body:not(.dark) [style*="background: #fff"] {
    background: #e8e2d8 !important;
}
body:not(.dark) [style*="background:#f8f6f0"],
body:not(.dark) [style*="background: #f8f6f0"],
body:not(.dark) [style*="background:#f8f8f8"] {
    background: #ede8df !important;
}
body:not(.dark) [style*="background:#f0ead6"],
body:not(.dark) [style*="background: #f0ead6"] {
    background: #e4ddd0 !important;
}

body.dark .pagination-custom a {
    background: #1a2e0f !important;
    border-color: #2d5a1b !important;
    color: #a8d878 !important;
}
body.dark .pagination-custom a:hover {
    background: #2d5a1b !important;
    color: #fff !important;
}
    </style>
</head>
<body>

<div style="padding-top: 72px;">
    @if(session('success'))
	<div style="position:fixed; top:80px; right:20px; z-index:9998; background:#1a3a0f; color:#a8d878; border:1px solid #4a7c2f; border-radius:10px; padding:14px 20px; font-size:14px; box-shadow:0 4px 20px rgba(0,0,0,0.2); animation:slideIn 0.3s ease;">
	    ✅ {{ session('success') }}
	</div>
	<style>
	@keyframes slideIn { from { opacity:0; transform:translateX(20px); } to { opacity:1; transform:translateX(0); } }
	</style>
	@endif
	@if(session('error'))
	<div style="position:fixed; top:80px; right:20px; z-index:9998; background:#3a0f0f; color:#f87171; border:1px solid #7f1d1d; border-radius:10px; padding:14px 20px; font-size:14px; box-shadow:0 4px 20px rgba(0,0,0,0.2);">
	    ❌ {{ session('error') }}
	</div>
	@endif
@yield('content')
</div>


<script>
(function() {
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark');
    }
})();
</script>

{{-- ПРЕЛОАДЕР --}}
<div id="preloader" style="position:fixed; inset:0; background:#1a3a0f; z-index:9999; display:flex; align-items:center; justify-content:center; transition:opacity 0.5s;">
    <div style="text-align:center;">
        <div style="width:60px; height:60px; border:3px solid rgba(168,216,120,0.3); border-top-color:#a8d878; border-radius:50%; animation:spin 0.8s linear infinite; margin:0 auto 16px;"></div>
        <div style="font-family:'Playfair Display',serif; color:#a8d878; font-size:18px;">Заповедник</div>
    </div>
</div>

{{-- КНОПКА НАВЕРХ --}}
<button id="back-to-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" style="position:fixed; bottom:32px; right:32px; width:48px; height:48px; background:#2d5a1b; color:#fff; border:none; border-radius:50%; font-size:20px; cursor:pointer; box-shadow:0 4px 16px rgba(0,0,0,0.2); opacity:0; transform:translateY(20px); transition:all 0.3s; z-index:999;">↑</button>

<style>
@keyframes spin { to { transform: rotate(360deg); } }

.fade-up {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}
.fade-up.visible {
    opacity: 1;
    transform: translateY(0);
}
</style>

<script>
window.addEventListener('load', () => {
    const pre = document.getElementById('preloader');
    pre.style.opacity = '0';
    setTimeout(() => pre.style.display = 'none', 500);
});

const topBtn = document.getElementById('back-to-top');
window.addEventListener('scroll', () => {
    if (window.scrollY > 400) {
        topBtn.style.opacity = '1';
        topBtn.style.transform = 'translateY(0)';
    } else {
        topBtn.style.opacity = '0';
        topBtn.style.transform = 'translateY(20px)';
    }
});

const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('visible');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.animal-card, .news-card, .stat-card, .col-md-3, .col-md-4').forEach(el => {
    el.classList.add('fade-up');
    observer.observe(el);
});
</script>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/">
            <img src="/images/logo.png" style="height:38px; width:auto;">
            <span style="font-family:'Playfair Display',serif; font-size:16px;">🌿Заповедник</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-auto" style="gap:2px;">

                <li class="nav-item">
                    <a class="nav-link" href="/">Главная</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/news">Новости</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="/about" data-bs-toggle="dropdown">О заповеднике</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/about/history">История заповедника</a></li>
                        <li><a class="dropdown-item" href="/about/science">Научная деятельность</a></li>
                        <li><a class="dropdown-item" href="/about/protection">Охрана заповедника</a></li>
                        <li><a class="dropdown-item" href="/about/achievements">Достижения</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link" href="/nature" style="padding-right:2px;"dropdown">Природа</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/nature/climate">☁️ Климат</a></li>
                        <li><a class="dropdown-item" href="/nature/relief">⛰️ Рельеф</a></li>
                        <li><a class="dropdown-item" href="/nature/geology">🪨 Геология</a></li>
                        <li><a class="dropdown-item" href="/nature/hydrography">💧 Гидрография</a></li>
                        <li><a class="dropdown-item" href="/nature/zoning">🗺️ Зонирование</a></li>
                        <li><a class="dropdown-item" href="/nature/soil">🌱 Почвы</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/nature/flora">🌿 Флора</a></li>
                        <li><a class="dropdown-item" href="/animals">🐾 Фауна</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/articles">Статьи</a>
                </li>

                <li class="nav-item dropdown">
                <a class="nav-link" href="/tourism" style="padding-right:2px;">Туризм</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="/tourism/routes">🗺️ Экологические маршруты</a></li>
                    <li><a class="dropdown-item" href="/tourism/camp">⛺ Экологический лагерь</a></li>
                    <li><a class="dropdown-item" href="/tourism/houses">🏡 Гостевые дома</a></li>
                    <li><a class="dropdown-item" href="/tourism/rules">📋 Правила и тарифы</a></li>
                </ul>
            </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Мероприятия</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/events/marsh-parkov">🌳 «Марш парков»</a></li>
                        <li><a class="dropdown-item" href="/events/den-zhuravlya">🦢 «День журавля»</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/gallery">Галерея</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/contacts">Контакты</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Ещё</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/documents">📄 Документы</a></li>
                        <li><a class="dropdown-item" href="/veterans">🎖️ Наши ветераны</a></li>
                        <li><a class="dropdown-item" href="/faq">❓ Частые вопросы</a></li>
                        @auth
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/favorites">❤️ Избранное</a></li>
                        @endauth
                    </ul>
                </li>

            </ul>

            <div class="d-flex align-items-center gap-1">
                <button id="theme-toggle" onclick="toggleTheme()" class="btn-nav" style="font-size:13px; padding:4px 8px; cursor:pointer; background:transparent;">🌙</button>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="/admin" class="btn-nav" style="font-size:11px; padding:4px 8px;">⚙️</a>
                    @endif
                    <form action="{{ route('newsletter.toggle') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-nav" style="font-size:12px; padding:4px 8px; background:{{ auth()->user()->newsletter ? 'rgba(168,216,120,0.3)' : 'transparent' }}; color:#fff;">{{ auth()->user()->newsletter ? '🔔' : '🔕' }}</button>
                    </form>
                    <form method="POST" action="/logout" class="d-inline">
                        @csrf
                        <button class="btn-nav" style="font-size:11px; padding:4px 10px; background:transparent;">Выйти</button>
                    </form>
                @else
                    <a href="/login" class="btn-nav" style="font-size:11px; padding:4px 10px;">Войти</a>
                    <a href="/register" class="btn-nav" style="font-size:11px; padding:4px 10px; background:rgba(255,255,255,0.15);">Регистрация</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<footer style="background:#1a3a0f; color:rgba(255,255,255,0.7); padding:64px 0 0; margin-top:64px;">
    <div class="container">

        {{-- Верхняя часть --}}
        <div class="row g-5 mb-5">

            {{-- Логотип и описание --}}
            <div class="col-md-4">
                <div style="font-family:'Playfair Display',serif; color:#fff; font-size:24px; margin-bottom:16px;">
                    🌿 Заповедник
                </div>
                <p style="font-size:14px; line-height:1.8; color:rgba(255,255,255,0.6); margin-bottom:20px;">
                    Казахстан Республикасы Экология және табиғи ресурстар министрлігі Орман шаруашылығы және жануарлар дүниесі комитеті.<br><br>
                    Комитет лесного хозяйства и животного мира Министерства экологии природных ресурсов Республики Казахстан.
                </p>
                {{-- Соцсети --}}
                <div style="display:flex; gap:10px;">
                    <a href="#" style="width:36px; height:36px; border-radius:8px; background:rgba(255,255,255,0.1); display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; font-size:16px; transition:background 0.2s;"
                        onmouseover="this.style.background='rgba(168,216,120,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">📘</a>
                    <a href="#" style="width:36px; height:36px; border-radius:8px; background:rgba(255,255,255,0.1); display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; font-size:16px; transition:background 0.2s;"
                        onmouseover="this.style.background='rgba(168,216,120,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">📷</a>
                    <a href="#" style="width:36px; height:36px; border-radius:8px; background:rgba(255,255,255,0.1); display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; font-size:16px; transition:background 0.2s;"
                        onmouseover="this.style.background='rgba(168,216,120,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">✈️</a>
                </div>
            </div>

            {{-- Навигация --}}
            <div class="col-md-2">
                <div style="font-size:12px; letter-spacing:2px; text-transform:uppercase; color:#a8d878; margin-bottom:20px; font-weight:500;">Навигация</div>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    @foreach([
                        ['/', 'Главная'],
                        ['/animals', 'Животные'],
                        ['/news', 'Новости'],
                        ['/gallery', 'Галерея'],
                        ['/articles', 'Статьи'],
                        ['/tourism', 'Туризм'],
                        ['/veterans', 'Ветераны'],
                        ['/documents', 'Документы'],
                        ['/contacts', 'Контакты'],
                    ] as [$href, $label])
                        <a href="{{ $href }}" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:14px; transition:color 0.2s;"
                            onmouseover="this.style.color='#a8d878'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            {{-- Контакты --}}
            <div class="col-md-3">
                <div style="font-size:12px; letter-spacing:2px; text-transform:uppercase; color:#a8d878; margin-bottom:20px; font-weight:500;">Контакты</div>
                <div style="display:flex; flex-direction:column; gap:14px;">
                    <div style="display:flex; gap:12px; align-items:flex-start;">
                        <span style="font-size:18px; line-height:1;">📍</span>
                        <div>
                            <div style="font-size:13px; color:rgba(255,255,255,0.4); margin-bottom:2px;">Адрес</div>
                            <div style="font-size:14px; color:rgba(255,255,255,0.8);">110300 Костанайская область, Наурзумский район</div>
                        </div>
                    </div>
                    <div style="display:flex; gap:12px; align-items:flex-start;">
                        <span style="font-size:18px; line-height:1;">📞</span>
                        <div>
                            <div style="font-size:13px; color:rgba(255,255,255,0.4); margin-bottom:2px;">Телефон</div>
                            <a href="tel:+70000000000" style="font-size:14px; color:rgba(255,255,255,0.8); text-decoration:none;">+7 (0000) XXX-XX-XX</a>
                        </div>
                    </div>
                    <div style="display:flex; gap:12px; align-items:flex-start;">
                        <span style="font-size:18px; line-height:1;">✉️</span>
                        <div>
                            <div style="font-size:13px; color:rgba(255,255,255,0.4); margin-bottom:2px;">Email</div>
                            <a href="mailto:info@zapovednik.kz" style="font-size:14px; color:rgba(255,255,255,0.8); text-decoration:none;">info@zapovednik.kz</a>
                        </div>
                    </div>
                    <div style="display:flex; gap:12px; align-items:flex-start;">
                        <span style="font-size:18px; line-height:1;">🕐</span>
                        <div>
                            <div style="font-size:13px; color:rgba(255,255,255,0.4); margin-bottom:2px;">Режим работы</div>
                            <div style="font-size:14px; color:rgba(255,255,255,0.8);">Пн–Пт: 9:00–18:00</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Карта --}}
            <div class="col-md-3">
                <div style="font-size:12px; letter-spacing:2px; text-transform:uppercase; color:#a8d878; margin-bottom:20px; font-weight:500;">Расположение</div>
                <div style="border-radius:12px; overflow:hidden; border:2px solid rgba(255,255,255,0.1);">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2718.0!2d64.5!3d51.2!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNTHCsDEyJzAwLjAiTiA2NMKwMzAnMDAuMCJF!5e0!3m2!1sru!2skz!4v1234567890"
                        width="100%"
                        height="180"
                        style="border:0; display:block; filter:grayscale(30%) contrast(1.1);"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                </div>
                <a href="https://maps.google.com/?q=51.2,64.5" target="_blank"
                    style="display:inline-block; margin-top:10px; font-size:13px; color:#a8d878; text-decoration:none;"
                    onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#a8d878'">
                    Открыть на Google Maps →
                </a>
            </div>
        </div>

        {{-- Нижняя полоса --}}
        <div style="border-top:1px solid rgba(255,255,255,0.1); padding:20px 0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <div style="font-size:13px; color:rgba(255,255,255,0.4);">
                © {{ date('Y') }} Заповедник. Все права защищены.
            </div>
            <div style="display:flex; gap:20px;">
                <a href="/faq" style="font-size:13px; color:rgba(255,255,255,0.4); text-decoration:none;"
                    onmouseover="this.style.color='#a8d878'" onmouseout="this.style.color='rgba(255,255,255,0.4)'">FAQ</a>
                <a href="/documents" style="font-size:13px; color:rgba(255,255,255,0.4); text-decoration:none;"
                    onmouseover="this.style.color='#a8d878'" onmouseout="this.style.color='rgba(255,255,255,0.4)'">Документы</a>
                <a href="/contacts" style="font-size:13px; color:rgba(255,255,255,0.4); text-decoration:none;"
                    onmouseover="this.style.color='#a8d878'" onmouseout="this.style.color='rgba(255,255,255,0.4)'">Контакты</a>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
window.addEventListener('load', () => {
    const pre = document.getElementById('preloader');
    pre.style.opacity = '0';
    setTimeout(() => pre.style.display = 'none', 500);
});

const topBtn = document.getElementById('back-to-top');
window.addEventListener('scroll', () => {
    if (window.scrollY > 400) {
        topBtn.style.opacity = '1';
        topBtn.style.transform = 'translateY(0)';
    } else {
        topBtn.style.opacity = '0';
        topBtn.style.transform = 'translateY(20px)';
    }
});

const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('visible');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.animal-card, .news-card, .col-md-3, .col-md-4').forEach(el => {
    el.classList.add('fade-up');
    observer.observe(el);
});
</script>
<script>
function toggleTheme() {
    const isDark = document.body.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    document.getElementById('theme-toggle').textContent = isDark ? '☀️' : '🌙';
}

document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('theme-toggle');
    if (btn && localStorage.getItem('theme') === 'dark') {
        btn.textContent = '☀️';
    }
});
</script>

</body>
</html>
