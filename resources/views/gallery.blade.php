@extends('layouts.app')
@section('content')
<style>
.gallery-section { background: #f8f6f0; }
body.dark .gallery-section { background: #0f1f09 !important; }
body.dark .album-card { background: #1a2e0f !important; border-color: #2d5a1b !important; }
body.dark .album-title { color: #c8e89a !important; }
body.dark .album-count { color: #6a9a4a !important; }
body.dark .tab-btn { color: #8aaa6a !important; }
body.dark .tab-btn.active { color: #a8d878 !important; border-color: #a8d878 !important; }

.album-card {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    text-decoration: none;
    display: block;
    border: 1.5px solid #e8e0d0;
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
}
.album-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.13);
    border-color: #2d5a1b;
}
.tab-btn {
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    padding: 10px 24px;
    font-size: 15px;
    font-weight: 600;
    color: #888;
    cursor: pointer;
    transition: color 0.2s, border-color 0.2s;
}
.tab-btn.active {
    color: #1a3a0f;
    border-bottom-color: #1a3a0f;
}
</style>

{{-- HERO --}}
<div style="position:relative; height:340px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; flex-direction:column; text-align:center;">
        <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:48px; margin:0 0 12px;">Галерея</h1>
        <div style="width:60px; height:3px; background:#a8d878; border-radius:2px;"></div>
    </div>
</div>

<div class="gallery-section" style="padding:48px 0 80px;">
    <div class="container" style="max-width:1000px;">

        {{-- ТАБЫ --}}
        <div style="display:flex; border-bottom:2px solid #e8e0d0; margin-bottom:36px;">
            <button class="tab-btn active" onclick="switchTab('photo', this)">📷 Фото</button>
            <button class="tab-btn" onclick="switchTab('video', this)">🎬 Видео</button>
        </div>

        {{-- ФОТО --}}
        <div id="tab-photo">
            <div class="row g-3">
                @foreach([
                    ['album-events',  '📅', 'Мероприятия',       '13 фото', 'meropriyatiya_01.jpg'],
                    ['album-forest',  '🌲', 'Лесная экосистема',  '33 фото', 'les_00001.jpg'],
                    ['album-water',   '💧', 'Водная экосистема',  '28 фото', 'voda_00034.jpg'],
                    ['album-steppe',  '🌾', 'Степная экосистема', '27 фото', 'step_00002.jpg'],
                ] as [$id, $icon, $title, $count, $cover])
                <div class="col-12 col-md-6 col-lg-3">
                    <a href="/gallery/{{ $id }}" class="album-card">
                        <div style="height:160px; background:linear-gradient(135deg,#1a3a0f,#4a7c2f); display:flex; align-items:center; justify-content:center; font-size:52px; position:relative; overflow:hidden;">
                            <img src="/images/{{ $cover }}" alt=""
                                 style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:0.55;"
                                 onerror="this.style.display='none'">
                            <span style="position:relative; z-index:1; text-shadow:0 2px 8px rgba(0,0,0,0.5);">{{ $icon }}</span>
                        </div>
                        <div style="padding:16px 18px;">
                            <div class="album-title" style="font-weight:700; color:#1a3a0f; font-size:14px; line-height:1.4; margin-bottom:6px;">{{ $title }}</div>
                            <div class="album-count" style="font-size:12px; color:#888;">{{ $count }}</div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ВИДЕО --}}
        <div id="tab-video" style="display:none;">
            <div class="row g-3">
                @foreach([
                    ['album-archive',  '🗂️', '1990 жылдардағы экскурсия. Архив',                                         '1 видео', 'O7vTtgf_Ecc'],
                    ['album-routes',   '🗺️', 'Экологические маршруты и тропы Наурзумского заповедника',                  '1 видео', 'cCCRhIKDAvQ'],
                    ['album-marsh',    '🌿', 'Марш Парков 2015, Наурзумский заповедник',                                  '1 видео', '6q-fqLbLQNg'],
                    ['album-skylarks', '🐦', 'Жаворонки Наурзумского заповедника',                                        '1 видео', 'Mwr-rqEPDwQ'],
                    ['album-zurnata',  '🐿️', 'Зурманята, Наурзумский заповедник',                                        '1 видео', '-16TEIM3R18'],
                    ['album-moose',    '🫎', 'Наурзумские лосята',                                                        '1 видео', 'cB81f83srNo'],
                ] as [$id, $icon, $title, $count, $ytid])
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="/gallery/{{ $id }}" class="album-card">
                        <div style="height:160px; background:linear-gradient(135deg,#0a1a2f,#1a3a5f); display:flex; align-items:center; justify-content:center; font-size:52px; position:relative; overflow:hidden;">
                            <img src="https://img.youtube.com/vi/{{ $ytid }}/mqdefault.jpg" alt=""
                                 style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:0.55;"
                                 onerror="this.style.display='none'">
                            {{-- Play button overlay --}}
                            <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; z-index:1;">
                                <div style="width:48px; height:48px; background:rgba(255,255,255,0.9); border-radius:50%; display:flex; align-items:center; justify-content:center;">
                                    <div style="width:0; height:0; border-top:10px solid transparent; border-bottom:10px solid transparent; border-left:16px solid #1a3a0f; margin-left:4px;"></div>
                                </div>
                            </div>
                        </div>
                        <div style="padding:16px 18px;">
                            <div class="album-title" style="font-weight:700; color:#1a3a0f; font-size:14px; line-height:1.4; margin-bottom:6px;">{{ $title }}</div>
                            <div class="album-count" style="font-size:12px; color:#888;">🎬 {{ $count }}</div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

<script>
function switchTab(tab, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-photo').style.display = tab === 'photo' ? 'block' : 'none';
    document.getElementById('tab-video').style.display = tab === 'video' ? 'block' : 'none';
}
</script>
@endsection
