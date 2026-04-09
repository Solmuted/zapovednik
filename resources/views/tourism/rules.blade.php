@extends('layouts.app')
@section('content')

<style>
body.dark .tourism-section .col-6 a > div,
body.dark .tourism-section .col-md-3 a > div {
    background: #1a2e0f !important;
}
body.dark .tourism-section .col-6 a div div,
body.dark .tourism-section .col-md-3 a div div {
    color: #c8e89a !important;
}
.nav-tourism-card { background: #fff; }
body.dark .nav-tourism-card { background: #1a2e0f !important; }
body.dark .nav-tourism-card div { color: #c8e89a !important; }
body.dark .nav-tourism-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.3) !important; }
.tourism-section { background: #f8f6f0; }
body.dark .tourism-section { background: #0f1f09 !important; }
body.dark .rules-card { background: #1a2e0f !important; border-color: #2d5a1b !important; }
body.dark .rules-title { color: #c8e89a !important; }
body.dark .rules-text { color: #8aaa6a !important; }
body.dark .rule-item { background: #152e0c !important; }
body.dark .price-row { border-color: #2d5a1b !important; }
body.dark .tab-btn { background: #152e0c !important; color: #6a9a4a !important; border-color: #2d5a1b !important; }
body.dark .tab-btn.active { background: #2d5a1b !important; color: #fff !important; }
body.dark .bank-block { background: #152e0c !important; border-color: #2d5a1b !important; }
body.dark table tbody tr { background: #1a2e0f !important; }
body.dark table tbody tr:nth-child(even) { background: #152e0c !important; }
body.dark table tbody td { color: #c8e89a !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:380px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt="" style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:10px;">Туризм</p>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:42px; margin:0;">📋 Правила и тарифы</h1>
        </div>
    </div>
</div>

<div class="tourism-section" style="padding:56px 0 80px;">
    <div class="container">

        {{-- НАВИГАЦИЯ --}}
        <div class="row g-3 justify-content-center mb-5">
            <div class="col-6 col-md-3">
                <a href="/tourism/houses" class="nav-tourism-card" style="border-radius:16px; padding:20px 12px; text-align:center; text-decoration:none; display:block; box-shadow:0 2px 12px rgba(0,0,0,0.07); transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size:40px; margin-bottom:8px;">🏡</div>
                    <div style="font-size:12px; font-weight:600; color:#1a3a0f;">Гостевые дома</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/houses" class="nav-tourism-card" style="border-radius:16px; padding:20px 12px; text-align:center; text-decoration:none; display:block; box-shadow:0 2px 12px rgba(0,0,0,0.07); transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size:40px; margin-bottom:8px;">🗺️</div>
                    <div style="font-size:12px; font-weight:600; color:#1a3a0f;">Эко маршруты</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/houses" class="nav-tourism-card" style="border-radius:16px; padding:20px 12px; text-align:center; text-decoration:none; display:block; box-shadow:0 2px 12px rgba(0,0,0,0.07); transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size:40px; margin-bottom:8px;">⛺</div>
                    <div style="font-size:12px; font-weight:600; color:#1a3a0f;">Эко лагерь</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                                <a href="/tourism/houses" class="nav-tourism-card" style="border-radius:16px; padding:20px 12px; text-align:center; text-decoration:none; display:block; box-shadow:0 2px 12px rgba(0,0,0,0.07); transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">

                    <div style="font-size:40px; margin-bottom:8px;">📋</div>
                    <div style="font-size:12px; font-weight:600; color:#1a3a0f;">Правила и тарифы</div>
                </a>
            </div>
        </div>

        <div style="max-width:900px; margin:0 auto;">

            {{-- ТАБЫ --}}
            <div style="display:flex; gap:8px; margin-bottom:32px; flex-wrap:wrap;">
                <button class="tab-btn active" onclick="showTab('visit', this)"
                        style="padding:10px 20px; border-radius:8px; border:1.5px solid #2d5a1b; background:#2d5a1b; color:#fff; font-size:13px; cursor:pointer; font-weight:500; transition:all 0.2s;">
                    🏛️ Правила посещения
                </button>
                <button class="tab-btn" onclick="showTab('visitcenter', this)"
                        style="padding:10px 20px; border-radius:8px; border:1.5px solid #c8bfaa; background:#fff; color:#555; font-size:13px; cursor:pointer; font-weight:500; transition:all 0.2s;">
                    🏫 Визит-центр
                </button>
                <button class="tab-btn" onclick="showTab('payment', this)"
                        style="padding:10px 20px; border-radius:8px; border:1.5px solid #c8bfaa; background:#fff; color:#555; font-size:13px; cursor:pointer; font-weight:500; transition:all 0.2s;">
                    💳 Оплата и реквизиты
                </button>
                <button class="tab-btn" onclick="showTab('tariffs', this)"
                        style="padding:10px 20px; border-radius:8px; border:1.5px solid #c8bfaa; background:#fff; color:#555; font-size:13px; cursor:pointer; font-weight:500; transition:all 0.2s;">
                    💰 Тарифы на услуги
                </button>
            </div>

            {{-- ТАБ 1: Правила посещения --}}
            <div id="tab-visit">
                <div class="rules-card" style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1px solid #e8e0d0; margin-bottom:24px;">
                    <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                        <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                        <h2 class="rules-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Что разрешено на территории</h2>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        @foreach([
                            ['✅','Передвижение на транспорте по дорогам общего пользования и специальным маршрутам'],
                            ['✅','Организованные экскурсии и туристские походы, согласованные с администрацией'],
                            ['✅','Любительский сбор плодов, ягод, грибов и лекарственных трав в специально отведённых местах'],
                            ['✅','Спортивные и эколого-просветительные мероприятия по согласованию с администрацией'],
                            ['✅','Профессиональная и любительская фото- и видеосъёмка'],
                            ['✅','Проведение учебных практик'],
                            ['✅','Сбор гербария и почвенных образцов для учебных целей'],
                        ] as [$icon,$text])
                        <div class="rule-item" style="display:flex; align-items:flex-start; gap:12px; padding:12px 16px; background:#f0f7e8; border-radius:8px;">
                            <span style="font-size:18px; flex-shrink:0;">{{ $icon }}</span>
                            <span class="rules-text" style="color:#2d5a1b; font-size:14px; line-height:1.6;">{{ $text }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="rules-card" style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1px solid #e8e0d0; margin-bottom:24px;">
                    <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                        <div style="width:48px; height:3px; background:#c0392b; border-radius:2px;"></div>
                        <h2 class="rules-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Что запрещено</h2>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        @foreach([
                            'Нахождение на территории без документа об оплате',
                            'Съезд и проезд вне дорог и специальных маршрутов',
                            'Стоянка автотранспорта вне установленных мест',
                            'Мытьё автотранспорта на берегах водоёмов',
                            'Разведение костров и мангалов вне специальных мест',
                            'Установка палаток вне отведённых мест',
                            'Отпугивание и прикармливание диких животных',
                            'Разорение гнёзд, нор, логовищ и муравейников',
                            'Вырубка, ломка и повреждение деревьев и кустарников',
                            'Разрушение памятников природы, истории и культуры',
                            'Сбор растений и лекарственного сырья вне разрешённых мест',
                            'Нанесение надписей и рисунков на деревья, камни и скалы',
                            'Самовольный выпас скота и сенокошение',
                            'Засорение территории бытовым мусором и отходами',
                        ] as $text)
                        <div class="rule-item" style="display:flex; align-items:flex-start; gap:12px; padding:12px 16px; background:#fff2f0; border-radius:8px; border:1px solid #fce4e4;">
                            <span style="font-size:18px; flex-shrink:0;">🚫</span>
                            <span class="rules-text" style="color:#c0392b; font-size:14px; line-height:1.6;">{{ $text }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div style="background:#f0f7e8; border-radius:12px; padding:20px 24px; border:1px solid #b7e08f;">
                    <p class="rules-text" style="color:#1a3a0f; font-size:14px; margin:0; line-height:1.7;">
                        📌 Посещение заповедника осуществляется только после оформления заявки за <strong>2 недели</strong> вперёд.
                    </p>
                    <div style="margin-top:12px; display:flex; gap:24px; flex-wrap:wrap; font-size:14px;">
                        <a href="tel:87145421141" style="color:#2d5a1b; text-decoration:none; font-weight:500;">📞 8(714-54)21-1-41</a>
                        <a href="tel:87145479012" style="color:#2d5a1b; text-decoration:none; font-weight:500;">📞 8(714-54)79-0-12</a>
                        <a href="mailto:naurzum_zapoopt@mail.ru" style="color:#2d5a1b; text-decoration:none; font-weight:500;">✉️ naurzum_zapoopt@mail.ru</a>
                    </div>
                </div>
            </div>

            {{-- ТАБ 2: Визит-центр --}}
            <div id="tab-visitcenter" style="display:none;">
                <div class="rules-card" style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1px solid #e8e0d0;">
                    <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                        <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                        <h2 class="rules-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Правила поведения в Визит-центре</h2>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:10px;">
                        @foreach([
                            ['👥','Посетители объединяются в группы от 10 до 20 человек во главе с руководителем'],
                            ['🎒','Посетители проходят в Визит-центр без сумок, портфелей, пакетов'],
                            ['🚭','Запрещено курить, вносить воду, еду, мороженое, употреблять жевательную резинку'],
                            ['👤','Посетители проходят по маршруту только в сопровождении экскурсовода'],
                            ['📸','Можно фотографироваться на фоне экспонатов (лось, степной орёл, фонтан)'],
                            ['🤫','Запрещено шуметь, кричать, громко разговаривать и перебивать экскурсовода'],
                            ['🙅','Нельзя трогать экспонаты руками, открывать витрины, заходить за ограждения'],
                            ['🏃','Запрещено бегать по лестницам, залезать на перила'],
                            ['🔥','Руководители и члены группы обязаны соблюдать правила пожарной безопасности'],
                        ] as [$icon,$text])
                        <div class="rule-item" style="display:flex; align-items:flex-start; gap:12px; padding:12px 16px; background:#f8f6f0; border-radius:8px;">
                            <span style="font-size:20px; flex-shrink:0;">{{ $icon }}</span>
                            <span class="rules-text" style="color:#444; font-size:14px; line-height:1.6;">{{ $text }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ТАБ 3: Оплата и реквизиты --}}
            <div id="tab-payment" style="display:none;">
                <div class="rules-card" style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1px solid #e8e0d0; margin-bottom:24px;">
                    <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                        <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                        <h2 class="rules-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Плата за посещение</h2>
                    </div>
                    <p class="rules-text" style="color:#555; font-size:14px; line-height:1.8; margin-bottom:20px;">
                        Ставка платы — <strong>0,1 МРП</strong> за каждый день пребывания на территории.
                    </p>
                    <div style="background:#f0f7e8; border-radius:10px; padding:16px 20px; border:1px solid #b7e08f;">
                        <p style="color:#1a3a0f; font-size:13px; margin:0; line-height:1.7;">
                            📌 Документ об оплате подлежит сохранению до конца пребывания посетителя.
                        </p>
                    </div>
                </div>

                <div class="bank-block rules-card" style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1px solid #e8e0d0;">
                    <div style="background:#1a3a0f; padding:20px 32px;">
                        <h3 style="font-family:'Playfair Display',serif; color:#a8d878; font-size:20px; margin:0;">🏦 Банковские реквизиты</h3>
                    </div>
                    <div style="padding:28px 32px;">
                        <div style="display:grid; grid-template-columns:auto 1fr; gap:12px 24px; font-size:14px;">
                            <span class="rules-text" style="color:#888;">БИК</span>
                            <strong class="rules-title" style="color:#1a3a0f; font-family:monospace; font-size:15px;">KKMFKZ2A</strong>
                            <span class="rules-text" style="color:#888;">БИН</span>
                            <strong class="rules-title" style="color:#1a3a0f; font-family:monospace; font-size:15px;">950240001626</strong>
                            <span class="rules-text" style="color:#888;">ИИК</span>
                            <strong class="rules-title" style="color:#1a3a0f; font-family:monospace; font-size:15px;">KZ150703012070037001</strong>
                            <span class="rules-text" style="color:#888;">КНП</span>
                            <strong class="rules-title" style="color:#1a3a0f; font-family:monospace; font-size:15px;">890</strong>
                            <span class="rules-text" style="color:#888;">КБЕ</span>
                            <strong class="rules-title" style="color:#1a3a0f; font-family:monospace; font-size:15px;">11</strong>
                        </div>
                        <button onclick="copyRekvizity()"
                                style="margin-top:20px; background:#eaf3de; color:#1a3a0f; border:1.5px solid #2d5a1b; padding:10px 20px; border-radius:8px; font-size:13px; cursor:pointer; transition:all 0.2s; width:100%;"
                                onmouseover="this.style.background='#2d5a1b';this.style.color='#fff'"
                                onmouseout="this.style.background='#eaf3de';this.style.color='#1a3a0f'">
                            📋 Скопировать реквизиты
                        </button>
                    </div>
                </div>
            </div>

            {{-- ТАБ 4: Тарифы --}}
            <div id="tab-tariffs" style="display:none;">
                <div class="rules-card" style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 2px 16px rgba(0,0,0,0.07); border:1px solid #e8e0d0; margin-bottom:24px;">
                    <div style="background:#1a3a0f; padding:20px 32px;">
                        <h3 style="font-family:'Playfair Display',serif; color:#a8d878; font-size:20px; margin:0;">💰 Тарифы на услуги заповедника</h3>
                        <p style="color:rgba(255,255,255,0.6); font-size:13px; margin:6px 0 0;">Создано: 30 мая 2022</p>
                    </div>
                    <div style="overflow-x:auto;">
                        <table style="width:100%; border-collapse:collapse; min-width:600px;">
                            <thead>
                                <tr style="background:#f8f6f0;">
                                    <th style="padding:12px 16px; text-align:left; font-size:12px; color:#888; font-weight:500; width:40px;">№</th>
                                    <th style="padding:12px 16px; text-align:left; font-size:12px; color:#888; font-weight:500;">Наименование услуги</th>
                                    <th style="padding:12px 16px; text-align:right; font-size:12px; color:#888; font-weight:500; white-space:nowrap; width:140px;">Тариф (тенге)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="border-top:2px solid #f0ead6;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px; vertical-align:top;">1</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333; vertical-align:top;">
                                        <div style="font-weight:500; margin-bottom:6px;">Услуги по санитарной очистке и благоустройству (на 1 чел/день)</div>
                                        <div style="font-size:13px; color:#555; line-height:1.8;">1) Взрослые граждане<br>2) Студенты<br>3) Дети школьного возраста<br>4) Инвалиды и дети дошкольного возраста</div>
                                    </td>
                                    <td style="padding:14px 16px; text-align:right; vertical-align:top;">
                                        <div style="font-size:13px; color:#1a3a0f; line-height:1.8; font-weight:500;">400 тг<br>300 тг<br>200 тг<br>0 тг</div>
                                    </td>
                                </tr>
                                <tr style="border-top:1px solid #f0ead6; background:#fafaf8;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px;">2</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333;">Предоставление палаточных лагерей (за 1 палатку/сутки)</td>
                                    <td style="padding:14px 16px; text-align:right; font-size:13px; color:#1a3a0f; font-weight:500;">500 тг</td>
                                </tr>
                                <tr style="border-top:1px solid #f0ead6;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px;">3</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333;">Места для размещения палаточных лагерей (за 1 м²/сутки)</td>
                                    <td style="padding:14px 16px; text-align:right; font-size:13px; color:#1a3a0f; font-weight:500;">500 тг</td>
                                </tr>
                                <tr style="border-top:1px solid #f0ead6; background:#fafaf8;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px; vertical-align:top;">4</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333; vertical-align:top;">
                                        <div style="font-weight:500; margin-bottom:6px;">Стоянки для транспорта (за 1 место/сутки)</div>
                                        <div style="font-size:13px; color:#555; line-height:1.8;">1) Легковые автомобили<br>2) Автобусы</div>
                                    </td>
                                    <td style="padding:14px 16px; text-align:right; vertical-align:top;">
                                        <div style="font-size:13px; color:#1a3a0f; line-height:1.8; font-weight:500;">250 тг<br>250 тг</div>
                                    </td>
                                </tr>
                                <tr style="border-top:1px solid #f0ead6;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px; vertical-align:top;">5</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333; vertical-align:top;">
                                        <div style="font-weight:500; margin-bottom:6px;">Услуги при посещении объектов заповедного фонда (на группу до 6 чел/день)</div>
                                        <div style="font-size:13px; color:#555; line-height:1.8;">1) Экскурсовод<br>2) Инспектор-проводник</div>
                                    </td>
                                    <td style="padding:14px 16px; text-align:right; vertical-align:top;">
                                        <div style="font-size:13px; color:#1a3a0f; line-height:1.8; font-weight:500;">950 тг<br>780 тг</div>
                                    </td>
                                </tr>
                                <tr style="border-top:1px solid #f0ead6; background:#fafaf8;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px;">6</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333;">Транспортные услуги (за 1 км) — легковой, микроавтобус</td>
                                    <td style="padding:14px 16px; text-align:right; font-size:13px; color:#1a3a0f; font-weight:500;">250 тг</td>
                                </tr>
                                <tr style="border-top:1px solid #f0ead6;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px;">7</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333;">Баня (на 1 человека/час)</td>
                                    <td style="padding:14px 16px; text-align:right; font-size:13px; color:#1a3a0f; font-weight:500;">1 000 тг</td>
                                </tr>
                                <tr style="border-top:1px solid #f0ead6; background:#fafaf8;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px; vertical-align:top;">8</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333; vertical-align:top;">
                                        <div style="font-weight:500; margin-bottom:6px;">Посещение Визит-центра (на 1 чел/1 посещение)</div>
                                        <div style="font-size:13px; color:#555; line-height:1.8;">1) Взрослые граждане<br>2) Студенты<br>3) Дети школьного возраста<br>4) Инвалиды и дети дошкольного возраста</div>
                                    </td>
                                    <td style="padding:14px 16px; text-align:right; vertical-align:top;">
                                        <div style="font-size:13px; color:#1a3a0f; line-height:1.8; font-weight:500;">400 тг<br>300 тг<br>200 тг<br>0 тг</div>
                                    </td>
                                </tr>
                                <tr style="border-top:1px solid #f0ead6;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px;">9</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333;">Гостиничные услуги без питания (на 1 чел/сутки)</td>
                                    <td style="padding:14px 16px; text-align:right; font-size:13px; color:#1a3a0f; font-weight:500;">1 500 тг</td>
                                </tr>
                                <tr style="border-top:1px solid #f0ead6; background:#fafaf8;">
                                    <td style="padding:14px 16px; color:#888; font-size:13px;">10</td>
                                    <td style="padding:14px 16px; font-size:14px; color:#333;">Юрта (на 1 чел/сутки)</td>
                                    <td style="padding:14px 16px; text-align:right; font-size:13px; color:#1a3a0f; font-weight:500;">1 500 тг</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div style="background:#fff8e1; border-radius:12px; padding:20px 24px; border:1.5px solid #ffd54f; margin-bottom:20px;">
                    <div style="font-size:15px; font-weight:600; color:#e65100; margin-bottom:8px;">⚠️ ВАЖНО!</div>
                    <p style="color:#555; font-size:14px; line-height:1.8; margin:0;">
                        Заповедник за предоставленные услуги <strong>не принимает наличный расчёт!</strong><br>
                        При посещении у туриста должно быть <strong>2 квитанции</strong>:
                    </p>
                    <div style="margin-top:12px; display:flex; flex-direction:column; gap:10px;">
                        <div style="background:#fff; border-radius:8px; padding:12px 16px; border:1px solid #ffe082; font-size:13px; color:#555;">
                            <strong style="color:#1a3a0f;">Квитанция №1</strong> — За использование ООПТ (0,1 МРП = 306 тг 30 тиын на чел.)<br>
                            <span style="color:#888;">КБК: 105313 → Наурзумское Управление Государственных Доходов</span>
                        </div>
                        <div style="background:#fff; border-radius:8px; padding:12px 16px; border:1px solid #ffe082; font-size:13px; color:#555;">
                            <strong style="color:#1a3a0f;">Квитанция №2</strong> — За оказанные услуги по тарифам заповедника<br>
                            <span style="color:#888;">ИИК: KZ150703012070037001 → Специальный счёт заповедника</span>
                        </div>
                    </div>
                </div>

                <div style="text-align:center; padding:20px;">
                    <a href="/docs/tariff2022.docx" target="_blank"
                       style="display:inline-flex; align-items:center; gap:8px; background:#1a3a0f; color:#fff; padding:12px 28px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:500; transition:background 0.2s;"
                       onmouseover="this.style.background='#2d5a1b'" onmouseout="this.style.background='#1a3a0f'">
                        ⬇️ Скачать тарифы (PDF)
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
function showTab(tab, btn) {
    ['visit','visitcenter','payment','tariffs'].forEach(t => {
        document.getElementById('tab-' + t).style.display = 'none';
    });
    document.getElementById('tab-' + tab).style.display = 'block';

    document.querySelectorAll('.tab-btn').forEach(b => {
        b.style.background = '#fff';
        b.style.color = '#555';
        b.style.borderColor = '#c8bfaa';
        b.classList.remove('active');
    });
    btn.style.background = '#2d5a1b';
    btn.style.color = '#fff';
    btn.style.borderColor = '#2d5a1b';
    btn.classList.add('active');
}

function copyRekvizity() {
    const text = `БИК: KKMFKZ2A\nБИН: 950240001626\nИИК: KZ150703012070037001\nКНП: 890\nКБЕ: 11`;
    navigator.clipboard.writeText(text).then(() => alert('Реквизиты скопированы!'));
}
</script>

@endsection
