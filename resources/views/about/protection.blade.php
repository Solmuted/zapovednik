@extends('layouts.app')
@section('content')
<style>
.protection-section { background: #f8f6f0; }
body.dark .protection-section { background: #0f1f09 !important; }
body.dark .protection-card { background: #1a2e0f !important; }
body.dark .protection-title { color: #c8e89a !important; }
body.dark .protection-text { color: #8aaa6a !important; }
body.dark .stat-item { background: #152e0c !important; }
body.dark .info-item { background: #152e0c !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:360px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <a href="/about" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">← О заповеднике</a>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">
                🛡️ Охрана заповедника
            </h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">Деятельность отдела службы охраны</div>
        </div>
    </div>
</div>

<div class="protection-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:960px;">

        {{-- INTRO --}}
        <div class="protection-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="protection-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Организация охраны территории</h2>
            </div>
            <div class="protection-text" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Сохранение экосистем заповедника достигается за счёт охраны территории, что способствует сохранению в естественном развитии природной среды. Организация охраны территории НГПЗ базируется на системном подходе — охранять необходимо не только территорию и границы заповедника, но и конкретные объекты.</p>
                <p>Формирование территориальной структуры охраны включает определение количества и мест размещения кордонов и опорных пунктов, организацию контрольно-пропускных пунктов и установку шлагбаумов.</p>
            </div>
        </div>

        {{-- КЛЮЧЕВЫЕ ПОКАЗАТЕЛИ --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:14px; margin-bottom:32px;">
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">👮</div>
                <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">42</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">госинспектора службы охраны</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🏠</div>
                <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">6</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">кордонов с закреплёнными территориями</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🗺️</div>
                <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">227</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">кварталов охраняемой территории</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">📍</div>
                <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">34</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">обхода</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌲</div>
                <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">5 173</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">га на одного инспектора</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">👁️</div>
                <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">20–30</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">км — дальность обнаружения пожара</div>
            </div>
        </div>

        {{-- ИНФРАСТРУКТУРА --}}
        <div class="protection-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="protection-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Инфраструктура охраны</h2>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:12px;">
                @foreach([
                    ['🏗️', 'ПХС II типа', '1 штука'],
                    ['🗼', 'Наблюдательная вышка ПНВ-1', 'Высота 35 м'],
                    ['📡', 'Стационарных постов', '6 постов с радиостанциями'],
                    ['🏚️', 'ПНВ (хозспособ)', '5 штук, высота 10 м'],
                    ['💧', 'Искусственных водоёмов', '6 обустроенных'],
                    ['🛣️', 'Подъезды к водоёмам', '4 обустроенных'],
                ] as [$icon, $name, $val])
                <div class="info-item" style="background:#f8f6f0; border-radius:10px; padding:16px 20px; display:flex; align-items:center; gap:14px;">
                    <span style="font-size:24px;">{{ $icon }}</span>
                    <div>
                        <div class="protection-title" style="font-size:13px; font-weight:600; color:#1a3a0f; margin-bottom:2px;">{{ $name }}</div>
                        <div class="protection-text" style="font-size:13px; color:#666;">{{ $val }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- СИСТЕМА ОХРАНЫ --}}
        <div class="protection-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="protection-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Система охраны</h2>
            </div>
            <div style="display:flex; flex-direction:column; gap:14px;">
                <div style="padding:24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #1a3a0f;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:15px; margin-bottom:10px;">🔒 Пассивная охрана</div>
                    <div class="protection-text" style="font-size:14px; color:#555; line-height:1.8;">Дежурство госинспекторов на обходах путём визуального наблюдения за территорией с стационарных постов. В пожароопасный период — круглосуточное дежурство на 6 постах.</div>
                </div>
                <div style="padding:24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #2d6b1a;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:15px; margin-bottom:10px;">🚗 Активная охрана</div>
                    <div class="protection-text" style="font-size:14px; color:#555; line-height:1.8;">Реальный объезд территории — конный, автомобильный — персонально закреплённой за каждым госинспектором, а также в составе оперативной группы из числа наиболее опытных инспекторов.</div>
                </div>
                <div style="padding:24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #4a7c2f;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:15px; margin-bottom:10px;">👥 Центральная оперативная группа</div>
                    <div class="protection-text" style="font-size:14px; color:#555; line-height:1.8;">В составе начальника службы охраны или инженера охраны и 3–5 госинспекторов. При необходимости привлекаются представители полиции или прокуратуры. Группа проверяет состояние заповедного режима и контролирует работу госинспекторов.</div>
                </div>
            </div>
        </div>

        {{-- ПРОТИВОПОЖАРНАЯ ЗАЩИТА --}}
        <div class="protection-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="protection-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">🔥 Противопожарная защита</h2>
            </div>
            <div class="protection-text" style="color:#444; font-size:15px; line-height:1.9; margin-bottom:24px;">
                <p>Одна из основных угроз биоразнообразия заповедника — лесные и степные пожары. Ежегодно разрабатываются планы противопожарной безопасности и тушения степных пожаров, а также планы совместных действий с ПЧ-16 с. Караменды. По периметру границы заповедника ежегодно проводится опашка почвы — создание полосы противопожарного разрыва.</p>
                <p>В каждом сельском округе Наурзумского района созданы добровольные пожарные формирования. Все возгорания степи тушатся на подступах к территории заповедника — за последние годы пожаров непосредственно на охраняемой территории не было.</p>
            </div>

            {{-- Техника --}}
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h3 class="protection-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:18px; margin:0;">Пожарная техника</h3>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:10px; margin-bottom:24px;">
                @foreach([
                    ['🚒', '3 пожарных автомобиля Зил-131'],
                    ['🚒', '2 пожарных автомобиля ГАЗ-66'],
                    ['🚗', '1 УАЗ-Фермер «Малый лесопожарный комплекс» (750 л)'],
                    ['🚗', '3 автомобиля УАЗ-пассажирские'],
                    ['🚜', '4 трактора МТЗ с плугом'],
                    ['🚜', '1 трактор ЮМЗ с водораздатчиком'],
                    ['🚜', '1 К-700 с плугом'],
                    ['🚛', 'Водовоз'],
                    ['💧', '15 ранцевых опрыскивателей'],
                    ['🔧', '4 зажигательных аппарата «Ермак»'],
                    ['🪣', '250 хлопушек'],
                ] as [$icon, $item])
                <div class="info-item" style="background:#f8f6f0; border-radius:10px; padding:12px 16px; display:flex; align-items:center; gap:12px;">
                    <span style="font-size:20px;">{{ $icon }}</span>
                    <span class="protection-text" style="font-size:13px; color:#444;">{{ $item }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ПРОФИЛАКТИКА --}}
        <div class="protection-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="protection-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">📋 Профилактика правонарушений</h2>
            </div>
            <div class="protection-text" style="color:#444; font-size:15px; line-height:1.9; margin-bottom:24px;">
                <p>Основная задача в области охраны территории — совершенствование охраны и повышение эффективности проводимых мероприятий. Деятельность государственных инспекторов заключается не только в борьбе с нарушителями природоохранного законодательства, но и в проведении разъяснительно-профилактической работы с местным населением и посетителями заповедника.</p>
            </div>
            <div style="display:flex; flex-direction:column; gap:10px;">
                @foreach([
                    ['📐', 'Территория разбита на 227 кварталов по карте масштаба 1:25 000, где 1 квартал равен от 1 до 4 км² и более. Каждый квартал обозначен специальными знаками с номерами.'],
                    ['📻', 'Используется радиотелефонная связь — любое возгорание за считанные минуты после обнаружения становится известно руководству заповедника.'],
                    ['🎓', 'Планируется создание условий для учёбы и повышения квалификации инспекторского состава, ежегодная весенняя техучёба рядового инспекторского состава.'],
                    ['👔', 'Повышение активности и престижа службы охраны — через улучшение условий труда, обеспечение форменным обмундированием и средствами индивидуальной защиты.'],
                    ['🔨', 'Ежегодно силами работников службы охраны осуществляется текущий ремонт зданий кордонов, покраска аншлагов и установка новых. Все работы завершаются в сентябре.'],
                ] as [$icon, $text])
                <div class="info-item" style="display:flex; gap:16px; padding:16px 20px; background:#f8f6f0; border-radius:10px; align-items:flex-start;">
                    <span style="font-size:22px; flex-shrink:0;">{{ $icon }}</span>
                    <span class="protection-text" style="font-size:14px; color:#555; line-height:1.7;">{{ $text }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
