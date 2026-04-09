@extends('layouts.app')
@section('content')
<style>
.gallery-section { background: #f8f6f0; }
body.dark .gallery-section { background: #0f1f09 !important; }
body.dark .video-card { background: #1a2e0f !important; border-color: #2d5a1b !important; }
body.dark .video-desc { color: #8aaa6a !important; }
body.dark .route-item { background: #152e0c !important; }
</style>

<div style="position:relative; height:300px; overflow:hidden; margin-top:-72px;">
    <img src="https://img.youtube.com/vi/cCCRhIKDAvQ/maxresdefault.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;"
         onerror="this.src='/images/slide_00005.jpg'">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,20,5,0.3), rgba(10,20,5,0.88));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <a href="/gallery" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">← Галерея</a>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:28px; margin:12px 0 8px; line-height:1.3;">🗺️ Экологические маршруты и тропы Наурзумского заповедника</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">🎥 Видео · 21 октября 2020</div>
        </div>
    </div>
</div>

<div class="gallery-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:860px;">

        {{-- ВИДЕО --}}
        <div class="video-card" style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1.5px solid #e8e0d0; margin-bottom:28px;">
            <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden;">
                <iframe
                    src="https://www.youtube.com/embed/cCCRhIKDAvQ"
                    title="Экологические маршруты и тропы Наурзумского заповедника"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    style="position:absolute; top:0; left:0; width:100%; height:100%;">
                </iframe>
            </div>
        </div>

        {{-- ОПИСАНИЕ --}}
        <div class="video-card" style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1.5px solid #e8e0d0; margin-bottom:28px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:20px; margin:0;">Об экологических маршрутах</h2>
            </div>
            <div class="video-desc" style="color:#444; font-size:15px; line-height:1.9;">
                <p>На экологических тропах Наурзумского заповедника туристы знакомятся с биоразнообразием заповедника. Здесь проходят практику студенты биологических факультетов региональных вузов.</p>
                <p>Одной из важнейших общественных задач сотрудников заповедника является создание благоприятных условий для непосредственного общения граждан с природой и знакомства с особенностями местной флоры и фауны при обеспечении сохранности уникальных природных и историко-культурных объектов.</p>
            </div>
        </div>

        {{-- МАРШРУТЫ --}}
        <div class="video-card" style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1.5px solid #e8e0d0;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:20px; margin:0;">Описание маршрутов</h2>
            </div>
            <div style="display:flex; flex-direction:column; gap:16px;">

                <div class="route-item" style="padding:22px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #1a3a0f;">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                        <span style="font-size:20px;">💧</span>
                        <div style="font-weight:700; color:#1a3a0f; font-size:15px;">Маршрут «Родник»</div>
                    </div>
                    <div class="video-desc" style="font-size:14px; color:#555; line-height:1.8;">
                        От центральной усадьбы до Бетагашского лесничества и обратно. С возвышения Докучаевского плато открывается панорама заповедника с березово-осиновым лесом Бетагаш, Наурзумским бором (160 кв. км.). Южнее бора — система пресных водоёмов Аксуат (около 200 кв. км.). На территории заметно самое крупное озеро — сор Котантал.
                    </div>
                </div>

                <div class="route-item" style="padding:22px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #2d6b1a;">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                        <span style="font-size:20px;">🌲</span>
                        <div style="font-weight:700; color:#1a3a0f; font-size:15px;">Маршрут «Наурзумский бор»</div>
                    </div>
                    <div class="video-desc" style="font-size:14px; color:#555; line-height:1.8;">
                        От центральной усадьбы до дома экологического просвещения (дача). С возвышения Докучаевского плато открывается панорама заповедника. Слева — система солоноватых озёр Сарымойын с мощными тростниковыми крепями. Ближе к бору озеро переходит в систему соров, ярко выделяющихся белизной отложенных солей. К югу — система пресных водоёмов Аксуат. На территории бора — самое крупное лесное озеро — сор Котантал.
                    </div>
                </div>

                <div class="route-item" style="padding:22px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #4a7c2f;">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                        <span style="font-size:20px;">🌿</span>
                        <div style="font-weight:700; color:#1a3a0f; font-size:15px;">Маршрут «Ландшафты Наурзума»</div>
                    </div>
                    <div class="video-desc" style="font-size:14px; color:#555; line-height:1.8;">
                        От центральной усадьбы через кордон «Сад» до оз. Жарколь. Из растений можно увидеть разнотравно-ковыльные ассоциации, мордовник обыкновенный, сосновые и берёзовые колки. Из животных встречаются лось, косуля, барсук, суслик, беркут, водно-болотные птицы и др.
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
