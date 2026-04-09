@extends('layouts.app')
@section('content')
<style>
.nature-sub-card {
    background: #f5f1e8;
    border-radius: 12px;
    padding: 16px;
    text-align: center;
    text-decoration: none;
    display: block;
    border: 1.5px solid #e8e0d0;
    transition: border-color 0.2s, transform 0.2s;
}
.nature-sub-card:hover {
    border-color: #2d5a1b;
    transform: translateY(-3px);
    background: #f5f1e8;
}
body.dark .nature-sub-card {
    background: #1a2e0f !important;
    border-color: #2d5a1b !important;
}
body.dark .nature-sub-card:hover {
    border-color: #a8d878 !important;
}
.nature-section { background: #f8f6f0; }
body.dark .nature-section { background: #0f1f09 !important; }
body.dark .nature-card { background: #1a2e0f !important; }
body.dark .nature-title { color: #c8e89a !important; }
body.dark .nature-text { color: #8aaa6a !important; }
body.dark .climate-item { background: #152e0c !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:360px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <a href="/nature" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">← Природа заповедника</a>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">
                🌤️ Климат
            </h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">📅 18 июля 2016</div>
        </div>
    </div>
</div>

<div class="nature-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        {{-- КЛЮЧЕВЫЕ ПОКАЗАТЕЛИ --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:14px; margin-bottom:32px;">
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌡️</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">−17…−18°C</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Средняя температура января</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">☀️</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">+24,2°C</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Средняя температура июля</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">📊</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">+2,4°C</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Средняя годовая температура</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌧️</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">233 мм</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Среднегодовые осадки</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌿</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">131 день</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Безморозный период</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌞</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">2000–2400 ч</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Солнечное сияние в год</div>
            </div>
        </div>

        {{-- ОСНОВНОЙ ТЕКСТ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">О климате</h2>
            </div>
            <div class="nature-text" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Климат резко континентальный, характеризующийся высокими амплитудами зимних и летних температур. Средняя температура января <strong>минус 17–18°С</strong>, абсолютный минимум — минус 45,7°C, средняя температура июля <strong>24,2°C</strong>, абсолютный максимум 41,6°C.</p>
                <p>Средняя годовая температура воздуха составляет <strong>2,4°C</strong>, средний годовой безморозный период в районе Наурзума — <strong>131 день</strong> (минимальная продолжительность 103 дня, максимальная — 154 дня). Зимние месяцы отличаются малой облачностью, выхолаживанием приземного слоя воздуха и сильными морозами.</p>
                <p>Атмосферные осадки зимнего периода крайне скудны. Устойчивый снежный покров устанавливается в конце ноября и разрушается в конце марта. Дней с метелью на широте Наурзума в среднем 19. Из-за сильных морозов и невысокого снежного покрова промерзание почвы идёт на глубину более 1 м.</p>
                <p>Полное оттаивание почвы обычно происходит в последней декаде апреля. В тёплое время года антициклональный режим ослабевает. За Урал проникают воздушные массы с Атлантики и циклоны с севера.</p>
                <p>Вместе с тем, непосредственному влиянию влажных воздушных масс атлантического происхождения препятствуют горы Урала, и нередко происходит приток континентального тропического воздуха с юга — из Средней Азии, сопровождаемый установлением особенно жаркой и сухой погоды, а также адвекцией тёплых воздушных масс из Турана.</p>
                <p>Продолжительность солнечного сияния в степях Азии составляет <strong>2000–2400 часов в год</strong>.</p>
                <p>Для региона характерны резкие колебания количества осадков по сезонам и годам. Среднегодовая сумма осадков составляет <strong>233 мм</strong>, из них 30–40% приходится на летние месяцы. Среднегодовая относительная влажность воздуха 70%, но 38–90 дней, а иногда и более 100 дней, она снижается до 30% и менее.</p>
            </div>
        </div>

        {{-- КЛИМАТИЧЕСКИЕ ОСОБЕННОСТИ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Климатические особенности</h2>
            </div>
            <div style="display:flex; flex-direction:column; gap:12px;">
                @foreach([
                    ['❄️', 'Зима', 'Малая облачность, сильные морозы, скудные осадки. Снежный покров — с конца ноября по конец марта. Промерзание почвы — глубже 1 м. В среднем 19 дней с метелью.'],
                    ['🌸', 'Весна', 'Полное оттаивание почвы — последняя декада апреля. Антициклональный режим ослабевает, проникают воздушные массы с Атлантики.'],
                    ['☀️', 'Лето', 'Жаркое и сухое. Средняя температура +24,2°C, абсолютный максимум +41,6°C. Нередок приток континентального тропического воздуха из Средней Азии.'],
                    ['🍂', 'Осень', 'Постепенное охлаждение, резкие колебания температур. 30–40% годовых осадков приходится на летне-осенний период.'],
                ] as [$icon, $season, $desc])
                <div class="climate-item" style="display:flex; gap:16px; padding:18px 20px; background:#f8f6f0; border-radius:10px; align-items:flex-start;">
                    <span style="font-size:28px; flex-shrink:0;">{{ $icon }}</span>
                    <div>
                        <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:4px;">{{ $season }}</div>
                        <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7;">{{ $desc }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- НАВИГАЦИЯ ПО РАЗДЕЛАМ --}}
        <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
            <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
            <span style="font-size:11px; color:#4a7c2f; letter-spacing:3px; text-transform:uppercase;">Другие разделы</span>
            <div style="flex:1; height:1px; background:#e8e0d0;"></div>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(130px,1fr)); gap:10px;">
            @foreach([
                ['/nature/relief',      '⛰️', 'Рельеф'],
                ['/nature/geology',     '🌵', 'Геология'],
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
