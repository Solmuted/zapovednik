@extends('layouts.app')
@section('content')
<style>
.nature-section { background: #f8f6f0; }
body.dark .nature-section { background: #0f1f09 !important; }

.nature-nav-card {
    background: #f5f1e8;
    border-radius: 16px;
    padding: 28px 16px;
    text-align: center;
    text-decoration: none;
    display: block;
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border: 1.5px solid transparent;
}
.nature-nav-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.15);
    border-color: #2d5a1b;
    background: #f5f1e8;
}
body.dark .nature-nav-card {
    background: #1a2e0f !important;
    box-shadow: 0 2px 12px rgba(0,0,0,0.3) !important;
}
body.dark .nature-nav-card:hover {
    border-color: #a8d878 !important;
}
body.dark .nav-card-label { color: #c8e89a !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:420px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; flex-direction:column; text-align:center; padding:20px;">
        <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Изучайте</p>
        <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:48px; margin:0 0 16px; line-height:1.2;">Природа заповедника</h1>
        <p style="color:rgba(255,255,255,0.8); font-size:16px; max-width:500px; margin:0;">Уникальные природные комплексы Наурзумского государственного природного заповедника</p>
    </div>
</div>

<div class="nature-section" style="padding:56px 0 80px;">
    <div class="container">
        <div class="text-center mb-5">
            <div style="display:flex; align-items:center; gap:16px; justify-content:center; margin-bottom:16px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:28px; margin:0;">Разделы</h2>
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
            </div>
        </div>

        <div class="row g-4 justify-content-center" style="max-width:900px; margin:0 auto;">
            <div class="col-6 col-md-3">
                <a href="/nature/climate" class="nature-nav-card">
                    <div style="font-size:52px; margin-bottom:14px;">🌤️</div>
                    <div class="nav-card-label" style="font-size:14px; font-weight:600; color:#1a3a0f;">Климат</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/nature/relief" class="nature-nav-card">
                    <div style="font-size:52px; margin-bottom:14px;">⛰️</div>
                    <div class="nav-card-label" style="font-size:14px; font-weight:600; color:#1a3a0f;">Рельеф</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/nature/geology" class="nature-nav-card">
                    <div style="font-size:52px; margin-bottom:14px;">🌵</div>
                    <div class="nav-card-label" style="font-size:14px; font-weight:600; color:#1a3a0f;">Геология</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/nature/hydrography" class="nature-nav-card">
                    <div style="font-size:52px; margin-bottom:14px;">💧</div>
                    <div class="nav-card-label" style="font-size:14px; font-weight:600; color:#1a3a0f;">Гидрография</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/nature/zoning" class="nature-nav-card">
                    <div style="font-size:52px; margin-bottom:14px;">🗺️</div>
                    <div class="nav-card-label" style="font-size:14px; font-weight:600; color:#1a3a0f;">Зонирование</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/nature/soils" class="nature-nav-card">
                    <div style="font-size:52px; margin-bottom:14px;">🌱</div>
                    <div class="nav-card-label" style="font-size:14px; font-weight:600; color:#1a3a0f;">Почвы</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/nature/flora" class="nature-nav-card">
                    <div style="font-size:52px; margin-bottom:14px;">🌸</div>
                    <div class="nav-card-label" style="font-size:14px; font-weight:600; color:#1a3a0f;">Флора</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/nature/fauna" class="nature-nav-card">
                    <div style="font-size:52px; margin-bottom:14px;">🦌</div>
                    <div class="nav-card-label" style="font-size:14px; font-weight:600; color:#1a3a0f;">Фауна</div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
