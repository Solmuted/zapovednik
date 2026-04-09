@extends('layouts.app')
@section('content')
<style>
.gallery-section { background: #f8f6f0; }
body.dark .gallery-section { background: #0f1f09 !important; }
body.dark .video-card { background: #1a2e0f !important; border-color: #2d5a1b !important; }
body.dark .video-desc { color: #8aaa6a !important; }
</style>

<div style="position:relative; height:300px; overflow:hidden; margin-top:-72px;">
    <img src="https://img.youtube.com/vi/O7vTtgf_Ecc/maxresdefault.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;"
         onerror="this.src='/images/slide_00005.jpg'">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,20,5,0.3), rgba(10,20,5,0.88));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <a href="/gallery" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">← Галерея</a>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:32px; margin:12px 0 8px; line-height:1.3;">🎬 1990 жылдардағы экскурсия. Архив</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">🎥 Видео · 13 ноября 2020</div>
        </div>
    </div>
</div>

<div class="gallery-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:860px;">

        {{-- ВИДЕО --}}
        <div class="video-card" style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1.5px solid #e8e0d0; margin-bottom:28px;">
            <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden;">
                <iframe
                    src="https://www.youtube.com/embed/O7vTtgf_Ecc"
                    title="1990 жылдардағы экскурсия. Архив"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    style="position:absolute; top:0; left:0; width:100%; height:100%;">
                </iframe>
            </div>
        </div>

        {{-- ОПИСАНИЕ --}}
        <div class="video-card" style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1.5px solid #e8e0d0;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:20px; margin:0;">Об архивном видео</h2>
            </div>
            <div class="video-desc" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Архив. 1990 жылдардың басы. Науырзым қорығы — Соснов орманшылығы, Сып-сын учаскесі.</p>
                <div style="display:flex; flex-direction:column; gap:10px; margin-top:20px;">
                    <div style="display:flex; gap:14px; padding:14px 18px; background:#f0f7e8; border-radius:10px; align-items:center;">
                        <span style="font-size:20px;">🎥</span>
                        <div>
                            <div style="font-size:12px; color:#888; margin-bottom:2px;">Оператор</div>
                            <div style="font-weight:600; color:#1a3a0f; font-size:14px;">Сергей Михайлов</div>
                        </div>
                    </div>
                    <div style="display:flex; gap:14px; padding:14px 18px; background:#f0f7e8; border-radius:10px; align-items:center;">
                        <span style="font-size:20px;">🌲</span>
                        <div>
                            <div style="font-size:12px; color:#888; margin-bottom:2px;">Егерь</div>
                            <div style="font-weight:600; color:#1a3a0f; font-size:14px;">Башаев Баки</div>
                        </div>
                    </div>
                    <div style="display:flex; gap:14px; padding:14px 18px; background:#f0f7e8; border-radius:10px; align-items:center;">
                        <span style="font-size:20px;">👩‍🏫</span>
                        <div>
                            <div style="font-size:12px; color:#888; margin-bottom:2px;">Экскурсию провела</div>
                            <div style="font-weight:600; color:#1a3a0f; font-size:14px;">Акильбекова Ж.А. — учитель начальных классов Өлеңді орта мектебі</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
