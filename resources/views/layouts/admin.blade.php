<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ — Заповедник</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #d6ddd6; margin: 0; transition: background 0.3s, color 0.3s; }

        .sidebar {
            position: fixed; left: 0; top: 0; bottom: 0;
            width: 240px; background: #1a3a0f;
            display: flex; flex-direction: column;
            z-index: 100;
        }
        .sidebar-logo { padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-logo a { font-family: 'Playfair Display', serif; color: #fff; text-decoration: none; font-size: 18px; display: flex; align-items: center; gap: 10px; }
        .sidebar-logo img { height: 36px; }
        .sidebar-logo span { color: #a8d878; font-size: 11px; display: block; margin-top: 2px; }
        .sidebar-nav { padding: 16px 0; flex: 1; }
        .nav-section { font-size: 10px; letter-spacing: 2px; color: rgba(255,255,255,0.35); padding: 16px 20px 6px; text-transform: uppercase; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 10px 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 14px; transition: all 0.2s; border-left: 3px solid transparent; }
        .sidebar-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .sidebar-link.active { background: rgba(168,216,120,0.15); color: #a8d878; border-left-color: #a8d878; }
        .sidebar-link .icon { font-size: 16px; width: 20px; text-align: center; }
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); }

        .main-content { margin-left: 240px; min-height: 100vh; }
        .topbar { background: #e8ede8; padding: 16px 32px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #ccd6cc; position: sticky; top: 0; z-index: 50; transition: background 0.3s; }
        .topbar-title { font-family: 'Playfair Display', serif; font-size: 22px; color: #1a3a0f; }
        .topbar-user { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: #2d5a1b; color: #a8d878; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 500; }
        .content-area { padding: 32px; }

        .stat-card { background: #e8ede8; border-radius: 12px; padding: 20px 24px; border: 1px solid #ccd6cc; }
        .stat-card .label { font-size: 12px; color: #888; margin-bottom: 6px; }
        .stat-card .value { font-family: 'Playfair Display', serif; font-size: 32px; color: #1a3a0f; }

        .stat-hover { transition: transform 0.2s, box-shadow 0.2s; cursor: pointer; }
        .stat-hover:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.1) !important; }

        .quick-action { display: flex; align-items: center; gap: 8px; background: #eaf3de; color: #1a3a0f; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; transition: background 0.2s; }
        .quick-action:hover { background: #c0dd97; color: #1a3a0f; }
        .quick-action-gray { background: #d6ddd6; color: #555; }
        .quick-action-gray:hover { background: #c8d0c8; color: #333; }

        .admin-table { background: #e8ede8; border-radius: 12px; overflow: hidden; border: 1px solid #ccd6cc; }
        .admin-table table { margin: 0; }
        .admin-table thead th { background: #1a3a0f; color: #fff; font-weight: 500; font-size: 13px; padding: 12px 16px; border: none; }
        .admin-table tbody td { padding: 12px 16px; font-size: 14px; border-color: #ccd6cc; vertical-align: middle; }
        .admin-table tbody tr:hover { background: #d6ddd6; }

        .btn-primary-green { background: #2d5a1b; color: #fff; border: none; padding: 8px 20px; border-radius: 8px; font-size: 13px; text-decoration: none; display: inline-block; transition: background 0.2s; cursor: pointer; }
        .btn-primary-green:hover { background: #1a3a0f; color: #fff; }
        .btn-edit { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; padding: 5px 12px; border-radius: 6px; font-size: 12px; text-decoration: none; display: inline-block; transition: all 0.2s; cursor: pointer; }
        .btn-edit:hover { background: #fcd34d; color: #92400e; }
        .btn-delete { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 5px 12px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: all 0.2s; }
        .btn-delete:hover { background: #fca5a5; }
        .badge-status { padding: 3px 10px; border-radius: 20px; font-size: 11px; }
        .form-control { border: 1px solid #b8c8b8; border-radius: 8px; padding: 10px 14px; font-size: 14px; background: #e8ede8; }
        .form-control:focus { border-color: #4a7c2f; box-shadow: 0 0 0 3px rgba(74,124,47,0.1); }
        .form-label { font-size: 13px; font-weight: 500; color: #444; margin-bottom: 6px; }
        .alert-success-custom { background: #f0f9eb; border: 1px solid #b7eb8f; color: #135200; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; font-size: 14px; }
        .alert-danger-custom { background: #fff2f0; border: 1px solid #ffccc7; color: #a8071a; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; font-size: 14px; }

        /* ===== ТЁМНАЯ ТЕМА ===== */
        body.dark { background: #0f1f09 !important; color: #d4e8b8; }
        body.dark .sidebar { background: #080f05 !important; }
        body.dark .main-content { background: #0f1f09 !important; }
        body.dark .topbar { background: #1a2e0f !important; border-color: #2d5a1b !important; }
        body.dark .topbar-title { color: #c8e89a !important; }
        body.dark [style*="font-size:14px; color:#444"] { color: #8aac6a !important; }
        body.dark #theme-toggle { border-color: #4a7c2f !important; color: #c8e89a !important; }

        body.dark .admin-table { background: #1a2e0f !important; border-color: #2d5a1b !important; }
        body.dark .admin-table thead th { background: #080f05 !important; }
        body.dark .admin-table tbody { background: #1a2e0f !important; }
        body.dark .admin-table tbody td { border-color: #2d5a1b !important; color: #c8e89a !important; background: #1a2e0f !important; }
        body.dark .admin-table tbody tr:hover td { background: #243d15 !important; }

        body.dark .stat-card { background: #1a2e0f !important; border-color: #2d5a1b !important; }
        body.dark .stat-card .label { color: #6a8a4a !important; }
        body.dark .stat-card .value { color: #c8e89a !important; }

        body.dark .stat-hover { background: #1a2e0f !important; border-color: #2d5a1b !important; }
        body.dark .stat-hover:hover { background: #243d15 !important; box-shadow: 0 8px 24px rgba(0,0,0,0.3) !important; }

        body.dark .quick-action { background: #243d15 !important; color: #c8e89a !important; }
        body.dark .quick-action:hover { background: #2d5a1b !important; color: #fff !important; }
        body.dark .quick-action-gray { background: #1a2e0f !important; color: #8aac6a !important; }
        body.dark .quick-action-gray:hover { background: #243d15 !important; color: #c8e89a !important; }

        body.dark .form-control { background: #1a2e0f !important; border-color: #2d5a1b !important; color: #c8e89a !important; }
        body.dark .form-label { color: #8aac6a !important; }
        body.dark .content-area { background: #0f1f09 !important; }

        body.dark [style*="background:#fff"] { background: #1a2e0f !important; }
        body.dark [style*="background: #fff"] { background: #1a2e0f !important; }
        body.dark [style*="background:#f0f4f0"] { background: #111f08 !important; }
        body.dark [style*="background: #f0f4f0"] { background: #111f08 !important; }
        body.dark [style*="background:#f8f8f8"] { background: #1a2e0f !important; }
        body.dark [style*="color:#1a3a0f"] { color: #c8e89a !important; }
        body.dark [style*="color: #1a3a0f"] { color: #c8e89a !important; }
        body.dark [style*="color:#888"] { color: #6a8a4a !important; }
        body.dark [style*="color:#666"] { color: #7a9a5a !important; }
        body.dark [style*="color:#444"] { color: #8aac6a !important; }
        body.dark [style*="border-bottom:1px solid #f0f4f0"] { border-color: #2d5a1b !important; }
        body.dark [style*="border-bottom: 1px solid #f0f4f0"] { border-color: #2d5a1b !important; }
        body.dark [style*="border:1px solid #e8ede8"] { border-color: #2d5a1b !important; }
        body.dark [style*="border: 1px solid #e8ede8"] { border-color: #2d5a1b !important; }
        body.dark [style*="background:#eaf3de"] { background: #1a3a0f !important; }
        body.dark [style*="background: #eaf3de"] { background: #1a3a0f !important; }
        body.dark [style*="background:linear-gradient(135deg, #1a3a0f"] { background: #080f05 !important; }
        body.dark .alert-success-custom { background: #1a3a0f !important; color: #a8d878 !important; border-color: #2d5a1b !important; }
        body.dark .alert-danger-custom { background: #3a0f0f !important; color: #f87171 !important; border-color: #7f1d1d !important; }

          /* Все белые блоки в светлой теме делаем мягче */
        body:not(.dark) [style*="background:#fff"],
        body:not(.dark) [style*="background: #fff"] {
            background: #e8ede8 !important;
        }
        body:not(.dark) [style*="background:#f8f6f0"],
        body:not(.dark) [style*="background:#f8f8f8"],
        body:not(.dark) [style*="background:#f0f4f0"] {
            background: #d6ddd6 !important;
        }
    </style>
</head>
<body>

<script>
(function() {
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark');
    }
})();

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

<div class="sidebar">
    <div class="sidebar-logo">
        <a href="/">
            <img src="/images/logo.png" onerror="this.style.display='none'">
            <div>
                Заповедник
                <span>Панель управления</span>
            </div>
        </a>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Главная</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->is('admin') && !request()->is('admin/*') ? 'active' : '' }}">
            <span class="icon">📊</span> Дашборд
        </a>
        <div class="nav-section">Контент</div>
        <a href="{{ route('admin.animals.index') }}" class="sidebar-link {{ request()->is('admin/animals*') ? 'active' : '' }}">
            <span class="icon">🐾</span> Животные
        </a>
        <a href="{{ route('admin.news.index') }}" class="sidebar-link {{ request()->is('admin/news*') ? 'active' : '' }}">
            <span class="icon">📰</span> Новости
        </a>
        <a href="{{ route('admin.veterans.index') }}" class="sidebar-link {{ request()->is('admin/veterans*') ? 'active' : '' }}">
            <span class="icon">🎖️</span> Ветераны
        </a>
        <a href="{{ route('admin.documents.index') }}" class="sidebar-link {{ request()->is('admin/documents*') ? 'active' : '' }}">
            <span class="icon">📄</span> Документы
        </a>
        <a href="{{ route('admin.articles.index') }}" class="sidebar-link {{ request()->is('admin/articles*') ? 'active' : '' }}">
            <span class="icon">📝</span> Статьи
        </a>
        <div class="nav-section">Пользователи</div>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->is('admin/users*') ? 'active' : '' }}">
            <span class="icon">👥</span> Пользователи
        </a>
        <a href="{{ route('admin.logs') }}" class="sidebar-link {{ request()->is('admin/logs*') ? 'active' : '' }}">
            <span class="icon">📋</span> Логи входов
        </a>
        <div class="nav-section">Навигация</div>
        <a href="/" class="sidebar-link">
            <span class="icon">🌿</span> На сайт
        </a>
    </nav>
    <div class="sidebar-footer">
        <div style="color:rgba(255,255,255,0.5); font-size:12px; margin-bottom:8px;">{{ auth()->user()->name }}</div>
        <form method="POST" action="/logout">
            @csrf
            <button style="background:none; border:none; color:rgba(255,255,255,0.5); font-size:13px; cursor:pointer; padding:0;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">Выйти</button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">@yield('page-title', 'Панель управления')</div>
        <div class="topbar-user">
            <button onclick="toggleTheme()" style="background:transparent; border:1px solid #e8ede8; border-radius:8px; padding:6px 12px; cursor:pointer; font-size:16px; transition:all 0.2s;" id="theme-toggle">🌙</button>
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div style="font-size:14px; color:#444;">{{ auth()->user()->name }}</div>
        </div>
    </div>
    <div class="content-area">
        @if(session('success'))
            <div class="alert-success-custom">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-danger-custom">❌ {{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
