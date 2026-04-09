@extends('layouts.app')
@section('content')
<style>
.history-section { background: #f8f6f0; }
body.dark .history-section { background: #0f1f09 !important; }
body.dark .history-card { background: #1a2e0f !important; }
body.dark .history-title { color: #c8e89a !important; }
body.dark .history-text { color: #8aaa6a !important; }
body.dark .timeline-item { border-color: #2d5a1b !important; }
body.dark .timeline-year { background: #1a3a0f !important; color: #a8d878 !important; }
body.dark .timeline-dot { background: #a8d878 !important; }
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
                📜 История заповедника
            </h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">Наурзумский государственный природный заповедник</div>
        </div>
    </div>
</div>

<div class="history-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        {{-- INTRO CARD --}}
        <div class="history-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="history-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Об организации</h2>
            </div>
            <div class="history-text" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Наурзумский государственный природный заповедник организован в <strong>1931 году</strong> Постановлением № 826 Совета Народных Комиссаров РСФСР и учреждён <strong>9 сентября 1934 года</strong> заседанием Президиума Казахского Центрального Исполнительного Комитета и Совета Народных Комиссаров Казахской АССР.</p>
                <p>Заповедник предназначен для сохранения и изучения в естественном состоянии природных процессов, типичных и уникальных экологических систем, биологического разнообразия и генетического фонда растительного и животного мира.</p>
                <p>Заповедник имеет статус природоохранного учреждения республиканского значения. По международной классификации МСОП относится к высшей категории охраняемых территорий — <strong>1а</strong>.</p>
            </div>
        </div>

        {{-- STATS --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:16px; margin-bottom:32px;">
            <div style="background:#1a3a0f; border-radius:14px; padding:24px; text-align:center;">
                <div style="font-size:32px; margin-bottom:8px;">🌿</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">687</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов высших растений</div>
            </div>
            <div style="background:#1a3a0f; border-radius:14px; padding:24px; text-align:center;">
                <div style="font-size:32px; margin-bottom:8px;">🦅</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">294</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">вида птиц</div>
            </div>
            <div style="background:#1a3a0f; border-radius:14px; padding:24px; text-align:center;">
                <div style="font-size:32px; margin-bottom:8px;">🦊</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">45</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов млекопитающих</div>
            </div>
            <div style="background:#1a3a0f; border-radius:14px; padding:24px; text-align:center;">
                <div style="font-size:32px; margin-bottom:8px;">🗺️</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">3</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">участка заповедника</div>
            </div>
        </div>

        {{-- УЧАСТКИ --}}
        <div class="history-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="history-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Участки заповедника</h2>
            </div>
            <div style="display:flex; flex-direction:column; gap:14px;">
                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #1a3a0f;">
                    <div class="history-title" style="font-weight:700; color:#1a3a0f; margin-bottom:6px;">🌲 Центральный Наурзумский</div>
                    <div class="history-text" style="font-size:14px; color:#555; line-height:1.7;">Системы пресных и солёных озёр, Наурзумский бор, степная речка Аккансай, различные типы степей, колковые березняки и осинники.</div>
                </div>
                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #2d6b1a;">
                    <div class="history-title" style="font-weight:700; color:#1a3a0f; margin-bottom:6px;">🏔️ Участок Сыпсын</div>
                    <div class="history-text" style="font-size:14px; color:#555; line-height:1.7;">Мелколиственные колковые леса, сухие луга, разнотравно-песчаноковыльные степи, небольшие заболоченные озёра в пойме реки Наурзум-карасу.</div>
                </div>
                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #4a7c2f;">
                    <div class="history-title" style="font-weight:700; color:#1a3a0f; margin-bottom:6px;">🌾 Урочище Терсек</div>
                    <div class="history-text" style="font-size:14px; color:#555; line-height:1.7;">Ленточный сосновый бор, типчаково-ковылковые и кустарниково-разнотравные степи, галофитные сообщества в долине реки Дана-Бике.</div>
                </div>
            </div>
        </div>

        {{-- TIMELINE --}}
        <div class="history-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:32px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="history-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Хронология</h2>
            </div>
            <div style="position:relative; padding-left:32px; border-left:2px solid #e0ddd5;">
                @foreach([
                    ['1929', 'Научная экспедиция подтвердила правильность выбора территории заповедника.'],
                    ['1930', 'Группа учёных под руководством профессора Ф. Ф. Шиллингера определила участки для организации заповедника.'],
                    ['1931', 'Постановлением № 826 СНК РСФСР официально утверждены границы заповедника. Площадь — 250 тыс. га.'],
                    ['1934', 'Заповедник учреждён 9 сентября заседанием Президиума КазЦИК.'],
                    ['1936', 'Изъяты восточные участки, добавлен западный. Площадь увеличилась до 320 тыс. га.'],
                    ['1951', 'Заповедник ликвидирован, на его базе организован Наурзумский лесхоз.'],
                    ['1966', 'Заповедник восстановлен в виде четырёх участков площадью 85 000 га.'],
                    ['1976', 'К участку Терсек присоединено 2000 га ковылковых степей с сурчиной колонией.'],
                    ['2004', 'Территория увеличилась на 103 687 га согласно постановлению Правительства РК.'],
                    ['2007', 'Наурзумская система озёр включена в международную сеть охраны белого журавля стерха.'],
                    ['2008', 'Заповедник вошёл в список Всемирного природного наследия ЮНЕСКО (г. Квебек, Канада).'],
                    ['2009', 'Заповедник включён в Рамсарский список водно-болотных угодий международного значения.'],
                ] as [$year, $text])
                <div class="timeline-item" style="position:relative; margin-bottom:24px; padding-bottom:24px; border-bottom:1px solid #f0ead6;">
                    <div class="timeline-dot" style="position:absolute; left:-39px; top:4px; width:14px; height:14px; background:#1a3a0f; border-radius:50%; border:2px solid #fff; box-shadow:0 0 0 2px #1a3a0f;"></div>
                    <div style="display:flex; align-items:flex-start; gap:16px;">
                        <div class="timeline-year" style="background:#f0f7e8; color:#1a3a0f; font-weight:700; font-size:14px; padding:4px 12px; border-radius:20px; white-space:nowrap; flex-shrink:0;">{{ $year }}</div>
                        <div class="history-text" style="font-size:14px; color:#555; line-height:1.7; padding-top:2px;">{{ $text }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
