@extends('layouts.app')
@section('content')
<style>
.gallery-section { background: #f8f6f0; }
body.dark .gallery-section { background: #0f1f09 !important; }
body.dark .video-card { background: #1a2e0f !important; border-color: #2d5a1b !important; }
body.dark .video-desc { color: #8aaa6a !important; }
</style>

<div style="position:relative; height:300px; overflow:hidden; margin-top:-72px;">
    <img src="https://img.youtube.com/vi/6q-fqLbLQNg/maxresdefault.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;"
         onerror="this.src='/images/slide_00005.jpg'">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,20,5,0.3), rgba(10,20,5,0.88));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <a href="/gallery" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">← Галерея</a>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:32px; margin:12px 0 8px; line-height:1.3;">🌿 Марш Парков 2015, Наурзумский заповедник</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">🎥 Видео · 14 декабря 2016</div>
        </div>
    </div>
</div>

<div class="gallery-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:860px;">

        {{-- ВИДЕО --}}
        <div class="video-card" style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1.5px solid #e8e0d0; margin-bottom:28px;">
            <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden;">
                <iframe
                    src="https://www.youtube.com/embed/6q-fqLbLQNg"
                    title="Марш Парков 2015, Наурзумский заповедник"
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
                <h2 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:20px; margin:0;">О мероприятии</h2>
            </div>
            <div class="video-desc" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Марш Парков 2015, Наурзумский заповедник. Международный праздник заповедников и национальных парков, проводится ежегодно в поддержку охраняемых природных территорий и получил название <strong>«Марш парков»</strong>.</p>
            </div>
            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:20px;">
                <span style="background:#f0f7e8; color:#1a3a0f; font-size:13px; padding:6px 16px; border-radius:20px; border:1px solid #c8e89a;">🌍 Международный праздник</span>
                <span style="background:#f0f7e8; color:#1a3a0f; font-size:13px; padding:6px 16px; border-radius:20px; border:1px solid #c8e89a;">📅 2015 год</span>
                <span style="background:#f0f7e8; color:#1a3a0f; font-size:13px; padding:6px 16px; border-radius:20px; border:1px solid #c8e89a;">🛡️ Охраняемые природные территории</span>
            </div>
        </div>

    </div>
</div>
@endsection
