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
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">🌵 Геология</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">📅 19 июля 2016</div>
        </div>
    </div>
</div>

<div class="nature-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        {{-- ПОКАЗАТЕЛИ --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:14px; margin-bottom:32px;">
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">📐</div>
                <div style="color:#a8d878; font-size:18px; font-weight:700; margin-bottom:4px;">100–150 м</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Отметки кровли палеозоя</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🪨</div>
                <div style="color:#a8d878; font-size:18px; font-weight:700; margin-bottom:4px;">500–700 м</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Мощность мезокайнозоя в грабенах</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌍</div>
                <div style="color:#a8d878; font-size:18px; font-weight:700; margin-bottom:4px;">5–7 м</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Мощность четвертичных отложений на водоразделах</div>
            </div>
        </div>

        {{-- ТЕКСТ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">О геологии</h2>
            </div>
            <div class="nature-text" style="color:#444; font-size:15px; line-height:1.9;">
                <p>В геоструктурном отношении Северо-Тургайской провинции соответствует <strong>Тургайский эпигерцинский прогиб</strong>. Отметки кровли палеозоя колеблются от 100 до 120–150 м и более, а мощность осадочного чехла в среднем не превышает первые сотни метров, постепенно нарастая от западных и восточных бортов прогиба к его осевой зоне.</p>
                <p>Резко увеличивается осадочная толща в <strong>погребённых грабенах фундамента</strong>, подобных, например, Наурзумскому, где разрезы мезокайнозоя достигают мощности 500–700 м и более.</p>
                <p>Платформенный чехол Тургайского прогиба сложен континентальными и морскими осадками <strong>от триаса до неогена и плейстоцена</strong> включительно.</p>
                <p>Особенно важным маркирующим горизонтом, который фиксируется по всей территории прогиба, являются отложения последней морской трансгрессии палеогена — <strong>соленосные горизонты чеганской свиты</strong> (верхний эоцен — нижний олигоцен).</p>
                <p>Выше них залегают исключительно континентальные слои, представленные песчано-глинистыми осадками олигоцена и миоцена, которые и участвуют в сложении столово-ступенчатого рельефа плато. <strong>Четвертичные отложения</strong> на междуречьях маломощны, редко превышают 5–7 м. Только в Тургайской ложбине их мощность возрастает до нескольких десятков метров.</p>
            </div>
        </div>

        {{-- СТРАТИГРАФИЯ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Стратиграфия</h2>
            </div>
            <div style="display:flex; flex-direction:column; gap:10px;">
                @foreach([
                    ['Четвертичные отложения', 'Маломощны (5–7 м) на водоразделах, до нескольких десятков метров в Тургайской ложбине.', '#e8f5d8'],
                    ['Олигоцен – миоцен', 'Континентальные песчано-глинистые осадки, формирующие столово-ступенчатый рельеф плато.', '#d8edcc'],
                    ['Чеганская свита (верхний эоцен – нижний олигоцен)', 'Ключевой маркирующий горизонт — соленосные отложения последней морской трансгрессии палеогена.', '#c8e0bc'],
                    ['Триас – палеоген', 'Платформенный чехол из континентальных и морских осадков. Мощность нарастает от бортов к осевой зоне прогиба.', '#b8d4aa'],
                    ['Палеозой (фундамент)', 'Кровля на отметках 100–150 м. В погребённых грабенах (Наурзумский) мезокайнозой достигает 500–700 м.', '#a8c898'],
                ] as [$era, $desc, $color])
                <div style="display:flex; gap:0; border-radius:10px; overflow:hidden;">
                    <div style="width:6px; background:#1a3a0f; flex-shrink:0;"></div>
                    <div style="padding:14px 18px; background:{{ $color }}; flex:1;">
                        <div style="font-weight:700; color:#1a3a0f; font-size:13px; margin-bottom:4px;">{{ $era }}</div>
                        <div class="nature-text" style="font-size:13px; color:#555; line-height:1.6;">{{ $desc }}</div>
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
                ['/nature/climate',     '🌤️', 'Климат'],
                ['/nature/relief',      '⛰️', 'Рельеф'],
                ['/nature/hydrography', '💧', 'Гидрография'],
                ['/nature/zoning',      '🗺️', 'Зонирование'],
                ['/nature/soils',       '🌱', 'Почвы'],
                ['/nature/flora',       '🌸', 'Флора'],
                ['/nature/fauna',       '🦌', 'Фауна'],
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
