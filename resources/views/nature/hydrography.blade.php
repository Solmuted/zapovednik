@extends('layouts.app')
@section('content')
<style>
.nature-section { background: #f8f6f0; }
body.dark .nature-section { background: #0f1f09 !important; }
body.dark .nature-card { background: #1a2e0f !important; }
body.dark .nature-title { color: #c8e89a !important; }
body.dark .nature-text { color: #8aaa6a !important; }
.nature-sub-card { background:#f5f1e8; border-radius:12px; padding:16px; text-align:center; text-decoration:none; display:block; border:1.5px solid #e8e0d0; transition:border-color 0.2s, transform 0.2s; }
.nature-sub-card:hover { border-color:#2d5a1b; transform:translateY(-3px); background:#f5f1e8; }
body.dark .nature-sub-card { background:#1a2e0f !important; border-color:#2d5a1b !important; }
body.dark .nature-sub-card:hover { border-color:#a8d878 !important; }
</style>

<div style="position:relative; height:360px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt="" style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <a href="/nature" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">← Природа заповедника</a>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">💧 Гидрография</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">📅 21 июля 2016</div>
        </div>
    </div>
</div>

<div class="nature-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        {{-- ПОКАЗАТЕЛИ --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:14px; margin-bottom:32px;">
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🏞️</div>
                <div style="color:#a8d878; font-size:18px; font-weight:700; margin-bottom:4px;">220 км²</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Площадь системы Аксуат в годы наполнения</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">💦</div>
                <div style="color:#a8d878; font-size:18px; font-weight:700; margin-bottom:4px;">126 км²</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Площадь системы Сарымоин</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">📏</div>
                <div style="color:#a8d878; font-size:18px; font-weight:700; margin-bottom:4px;">85 км</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Длина реки Наурзум-карасу</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌊</div>
                <div style="color:#a8d878; font-size:18px; font-weight:700; margin-bottom:4px;">2,5–3 м</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Макс. глубина озёр ложбины</div>
            </div>
        </div>

        {{-- ОСНОВНОЙ ТЕКСТ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">О гидрографии</h2>
            </div>
            <div class="nature-text" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Наурзумский заповедник располагается на <strong>широтном водоразделе</strong> между бассейнами рек Тобол на севере и Тургай на юге. Речная сеть представлена лишь временными водотоками, имеющими сезонный весенний сток и преимущественно широтное направление — со склонов плато в Тургайскую ложбину.</p>
                <p>Наиболее крупные реки восточного направления — <strong>Дана-Бике</strong> (58 км) и <strong>Наурзум-карасу</strong> (85 км) — имеют выраженные бассейны и выработанные долины. Во время весеннего половодья их русла наполняются водой, образуя мелководные лиманы. В нижнем течении сохраняются постоянные плёсы до 1 км длиной и до 20–25 м шириной.</p>
                <p>Более крутые склоны восточного плато дренированы значительно сильнее. Через каждые 10–12 км их прорезают короткие (10–15 км) саи рек <strong>Моин, Аккансай, Куркуутал</strong> и других. Ещё одна река-водоток <strong>Улькен-Карагелга</strong> течёт с юго-запада.</p>
                <p>Основными источниками водоснабжения территории являются <strong>атмосферные осадки</strong> и <strong>грунтовые воды</strong>.</p>
            </div>
        </div>

        {{-- ОЗЁРА --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Озёрные системы</h2>
            </div>
            <div class="nature-text" style="color:#444; font-size:15px; line-height:1.9; margin-bottom:24px;">
                <p>В Тургайской ложбине разбросано большое количество озёр — плоских блюдцеобразных котловин с глубинами, редко превышающими 2,5–3 м. Все они бессточные, <strong>сорово-дефляционного происхождения</strong> с материково-озерным режимом.</p>
                <p>Озёра имеют многолетние циклы обводнения, следующие климатическим циклам увлажнённости. Такой природный механизм <strong>останавливает и поворачивает вспять процессы засоления</strong> озёрных котловин, заиления и зарастания жёсткой надводной растительностью.</p>
            </div>
            <div style="display:flex; flex-direction:column; gap:12px;">
                @foreach([
                    ['🏞️', 'Система пресных озёр Аксуат', 'Крупнейшая система заповедника. В годы наполнения площадь зеркала достигает 220 км².'],
                    ['💧', 'Система озёр Сарымоин', 'Система пресных и солёных озёр. В годы наполнения площадь достигает 126 км².'],
                    ['🌊', 'Озёра Жарколь, Жарман', 'Входят в систему Сарымоин. Разделены массивами дюнно-бугристых эоловых песков.'],
                ] as [$icon, $name, $desc])
                <div style="display:flex; gap:16px; padding:18px 20px; background:#f0f7e8; border-radius:10px; border-left:4px solid #1a3a0f; align-items:flex-start;">
                    <span style="font-size:24px; flex-shrink:0;">{{ $icon }}</span>
                    <div>
                        <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:4px;">{{ $name }}</div>
                        <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7;">{{ $desc }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ДРУГИЕ РАЗДЕЛЫ --}}
        <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
            <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
            <span style="font-size:11px; color:#4a7c2f; letter-spacing:3px; text-transform:uppercase;">Другие разделы</span>
            <div style="flex:1; height:1px; background:#e8e0d0;"></div>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(130px,1fr)); gap:10px;">
            @foreach([
                ['/nature/climate',  '🌤️', 'Климат'],
                ['/nature/relief',   '⛰️', 'Рельеф'],
                ['/nature/geology',  '🌵', 'Геология'],
                ['/nature/zoning',   '🗺️', 'Зонирование'],
                ['/nature/soils',    '🌱', 'Почвы'],
                ['/nature/flora',    '🌸', 'Флора'],
                ['/nature/fauna',    '🦌', 'Фауна'],
            ] as [$url, $icon, $label])
            <a href="{{ $url }}" class="nature-sub-card">
                <div style="font-size:24px; margin-bottom:6px;">{{ $icon }}</div>
                <div style="font-size:12px; font-weight:600; color:#1a3a0f;">{{ $label }}</div>
            </a>
            @endforeach
        </div>

    </div>
</div>
@endsection
