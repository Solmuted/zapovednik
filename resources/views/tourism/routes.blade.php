@extends('layouts.app')
@section('content')

<style>
.tourism-section { background: #f8f6f0; }
body.dark .tourism-section { background: #0f1f09 !important; }

.tourism-nav-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px 16px;
    text-align: center;
    text-decoration: none;
    display: block;
    transition: transform 0.25s, box-shadow 0.25s;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border: 1.5px solid transparent;
}
.tourism-nav-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.15);
    border-color: #2d5a1b;
}
body.dark .tourism-nav-card {
    background: #1a2e0f !important;
    box-shadow: 0 2px 12px rgba(0,0,0,0.3) !important;
}
body.dark .tourism-nav-card:hover {
    border-color: #a8d878 !important;
}
body.dark .nav-card-label { color: #c8e89a !important; }

.route-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 24px;
    border-bottom: 1px solid #f0ead6;
    cursor: pointer;
    transition: background 0.15s;
    text-decoration: none;
}
.route-row:hover { background: #f5f2ec; }
body.dark .route-row { border-color: #2d5a1b !important; }
body.dark .route-row:hover { background: #243d15 !important; }
body.dark .route-title { color: #c8e89a !important; }
body.dark .route-date { color: #6a9a4a !important; }
body.dark .routes-table { background: #1a2e0f !important; border-color: #2d5a1b !important; }
body.dark .routes-thead { background: #152e0c !important; }
body.dark .routes-thead th { color: #a8d878 !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:420px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; flex-direction:column; text-align:center; padding:20px;">
        <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Откройте для себя</p>
        <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:48px; margin:0 0 16px; line-height:1.2;">Экологический туризм</h1>
        <p style="color:rgba(255,255,255,0.8); font-size:16px; max-width:500px; margin:0;">Уникальные маршруты по дикой природе Наурзумского заповедника</p>
    </div>
</div>

<div class="tourism-section" style="padding:56px 0 80px;">
    <div class="container">

        {{-- НАВИГАЦИЯ ПО РАЗДЕЛАМ --}}
        <div class="row g-3 justify-content-center mb-5">
            <div class="col-6 col-md-3">
                <a href="/tourism/houses" class="tourism-nav-card">
                    <div style="font-size:48px; margin-bottom:12px;">🏡</div>
                    <div class="nav-card-label" style="font-size:13px; font-weight:600; color:#1a3a0f;">Гостевые дома</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/routes" class="tourism-nav-card" style="border-color:#2d5a1b; background:#f0f7e8;">
                    <div style="font-size:48px; margin-bottom:12px;">🗺️</div>
                    <div class="nav-card-label" style="font-size:13px; font-weight:600; color:#1a3a0f;">Эко маршруты</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/camp" class="tourism-nav-card">
                    <div style="font-size:48px; margin-bottom:12px;">⛺</div>
                    <div class="nav-card-label" style="font-size:13px; font-weight:600; color:#1a3a0f;">Эко лагерь</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/rules" class="tourism-nav-card">
                    <div style="font-size:48px; margin-bottom:12px;">📋</div>
                    <div class="nav-card-label" style="font-size:13px; font-weight:600; color:#1a3a0f;">Правила и тарифы</div>
                </a>
            </div>
        </div>

        {{-- ЗАГОЛОВОК РАЗДЕЛА --}}
        <div class="text-center mb-5">
            <div style="display:flex; align-items:center; gap:16px; justify-content:center; margin-bottom:16px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:28px; margin:0;">Экологические маршруты</h2>
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
            </div>
            <p style="color:#666; font-size:15px; max-width:600px; margin:0 auto;">Исследуйте удивительную природу заповедника по специально разработанным экологическим тропам</p>
        </div>

        {{-- ТАБЛИЦА МАРШРУТОВ --}}
        <div style="max-width:860px; margin:0 auto;">
            <div class="routes-table" style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1px solid #e8e0d0;">
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr class="routes-thead" style="background:#1a3a0f;">
                            <th style="padding:16px 24px; text-align:left; font-size:13px; color:#a8d878; font-weight:500; letter-spacing:0.5px;">Название маршрута</th>
                            <th style="padding:16px 24px; text-align:left; font-size:13px; color:#a8d878; font-weight:500; white-space:nowrap; width:180px;">Дата</th>
                        </tr>
                    </thead>
                    <tbody>

                        <tr>
                            <td colspan="2" style="padding:0;">
                                <a href="/tourism/routes/naurzum-bor" class="route-row" style="display:flex;">
                                    <div style="display:flex; align-items:center; gap:16px; flex:1;">
                                        <div style="width:40px; height:40px; background:#eaf3de; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">🌲</div>
                                        <span class="route-title" style="font-size:14px; color:#1a3a0f; font-weight:500;">Экскурсионный маршрут «Наурзумский бор»</span>
                                    </div>
                                    <span class="route-date" style="font-size:13px; color:#888; white-space:nowrap; margin-left:16px;">06 сентября 2020</span>
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="padding:0;">
                                <a href="/tourism/routes/sypsyn" class="route-row" style="display:flex;">
                                    <div style="display:flex; align-items:center; gap:16px; flex:1;">
                                        <div style="width:40px; height:40px; background:#eaf3de; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">🏔️</div>
                                        <span class="route-title" style="font-size:14px; color:#1a3a0f; font-weight:500;">Экскурсионный маршрут «Останцы»</span>
                                    </div>
                                    <span class="route-date" style="font-size:13px; color:#888; white-space:nowrap; margin-left:16px;">05 сентября 2020</span>
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="padding:0;">
                                <a href="/tourism/routes/rodnik" class="route-row" style="display:flex;">
                                    <div style="display:flex; align-items:center; gap:16px; flex:1;">
                                        <div style="width:40px; height:40px; background:#eaf3de; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">💧</div>
                                        <span class="route-title" style="font-size:14px; color:#1a3a0f; font-weight:500;">Экскурсионный маршрут «Родник»</span>
                                    </div>
                                    <span class="route-date" style="font-size:13px; color:#888; white-space:nowrap; margin-left:16px;">05 сентября 2020</span>
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="padding:0;">
                                <a href="/tourism/routes/lebedinka" class="route-row" style="display:flex;">
                                    <div style="display:flex; align-items:center; gap:16px; flex:1;">
                                        <div style="width:40px; height:40px; background:#eaf3de; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">🦅</div>
                                        <span class="route-title" style="font-size:14px; color:#1a3a0f; font-weight:500;">Экскурсионный маршрут «Лебединый»</span>
                                    </div>
                                    <span class="route-date" style="font-size:13px; color:#888; white-space:nowrap; margin-left:16px;">05 сентября 2020</span>
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="padding:0;">
                                <a href="/tourism/routes/landshafty" class="route-row" style="display:flex;">
                                    <div style="display:flex; align-items:center; gap:16px; flex:1;">
                                        <div style="width:40px; height:40px; background:#eaf3de; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">🌿</div>
                                        <span class="route-title" style="font-size:14px; color:#1a3a0f; font-weight:500;">Экскурсионный маршрут «Ландшафты Наурзума»</span>
                                    </div>
                                    <span class="route-date" style="font-size:13px; color:#888; white-space:nowrap; margin-left:16px;">04 сентября 2020</span>
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="padding:0;">
                                <a href="/tourism/routes/drevnie-sary" class="route-row" style="display:flex; border-bottom:none;">
                                    <div style="display:flex; align-items:center; gap:16px; flex:1;">
                                        <div style="width:40px; height:40px; background:#eaf3de; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">🏕️</div>
                                        <span class="route-title" style="font-size:14px; color:#1a3a0f; font-weight:500;">Экскурсионный маршрут «Донгелек сор»</span>
                                    </div>
                                    <span class="route-date" style="font-size:13px; color:#888; white-space:nowrap; margin-left:16px;">04 сентября 2020</span>
                                </a>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>

        {{-- ИНФО БЛОК --}}
        <div style="max-width:860px; margin:32px auto 0; display:grid; grid-template-columns:repeat(auto-fill, minmax(240px,1fr)); gap:16px;">
            <div style="background:#1a3a0f; border-radius:14px; padding:24px; text-align:center;">
                <div style="font-size:36px; margin-bottom:10px;">🕐</div>
                <div style="color:#a8d878; font-size:13px; font-weight:600; margin-bottom:6px;">Время посещения</div>
                <div style="color:rgba(255,255,255,0.7); font-size:13px;">С 8:00 до 18:00</div>
            </div>
            <div style="background:#1a3a0f; border-radius:14px; padding:24px; text-align:center;">
                <div style="font-size:36px; margin-bottom:10px;">👤</div>
                <div style="color:#a8d878; font-size:13px; font-weight:600; margin-bottom:6px;">Сопровождение</div>
                <div style="color:rgba(255,255,255,0.7); font-size:13px;">Только с экскурсоводом</div>
            </div>
            <div style="background:#1a3a0f; border-radius:14px; padding:24px; text-align:center;">
                <div style="font-size:36px; margin-bottom:10px;">📞</div>
                <div style="color:#a8d878; font-size:13px; font-weight:600; margin-bottom:6px;">Запись</div>
                <div style="color:rgba(255,255,255,0.7); font-size:13px;">8 777 268 03 05</div>
            </div>
        </div>

    </div>
</div>

@endsection
