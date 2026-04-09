@extends('layouts.app')
@section('content')
<style>
.science-section { background: #f8f6f0; }
body.dark .science-section { background: #0f1f09 !important; }
body.dark .science-card { background: #1a2e0f !important; }
body.dark .science-title { color: #c8e89a !important; }
body.dark .science-text { color: #8aaa6a !important; }
body.dark .science-table th { background: #152e0c !important; color: #a8d878 !important; }
body.dark .science-table td { border-color: #2d5a1b !important; color: #8aaa6a !important; }
body.dark .science-table tr:hover td { background: #243d15 !important; }
body.dark .topic-item { background: #152e0c !important; }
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
                🔬 Научная деятельность
            </h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">Наурзумский государственный природный заповедник</div>
        </div>
    </div>
</div>

<div class="science-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:960px;">

        {{-- INTRO --}}
        <div class="science-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Научные исследования</h2>
            </div>
            <div class="science-text" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Научным отделом в соответствии с утверждённым перспективным тематическим планом научных исследований Наурзумского государственного природного заповедника на 2011–2015 годы, рабочими программами научных исследований на 2006–2011 годы и «планом НИР» продолжалось проведение научно-исследовательских работ. В основу темы легли идеи и методики Летописи природы.</p>
            </div>
        </div>

        {{-- ИССЛЕДОВАНИЯ --}}
        <div class="science-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Проводимые исследования</h2>
            </div>

            {{-- Летопись природы --}}
            <div class="topic-item" style="background:#f0f7e8; border-radius:12px; padding:24px; margin-bottom:16px; border-left:4px solid #1a3a0f;">
                <div style="font-weight:700; color:#1a3a0f; font-size:15px; margin-bottom:12px;">1. Тема: «Летопись природы Наурзумского заповедника»</div>
                <div class="science-text" style="font-size:14px; color:#555; margin-bottom:8px;"><strong>Цель:</strong> регистрация природных процессов и явлений на территории НГПЗ.</div>
                <div style="display:flex; flex-wrap:wrap; gap:8px; margin-top:12px;">
                    @foreach(['Рельеф, почвы', 'Погодные условия', 'Гидрология озёр', 'Календарь природы', 'Флора и растительность', 'Фауна и животный мир', 'Научно-исследовательская работа', 'Антропогенная деятельность'] as $item)
                    <span style="background:#1a3a0f; color:#a8d878; font-size:12px; padding:4px 12px; border-radius:20px;">{{ $item }}</span>
                    @endforeach
                </div>
            </div>

            <div class="topic-item" style="background:#f0f7e8; border-radius:12px; padding:20px; margin-bottom:12px; border-left:4px solid #2d6b1a;">
                <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">2. Мониторинг биоразнообразия флоры и растительности НГПЗ</div>
                <div class="science-text" style="font-size:13px; color:#666;">Исполнитель: <strong>Зейнелова М. А.</strong></div>
            </div>
            <div class="topic-item" style="background:#f0f7e8; border-radius:12px; padding:20px; margin-bottom:12px; border-left:4px solid #2d6b1a;">
                <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">3. Роль Наурзумского заповедника в сохранении редких видов птиц Северо-Тургайского региона</div>
                <div class="science-text" style="font-size:13px; color:#666;">Исполнитель: <strong>Брагин Е. А.</strong></div>
            </div>
            <div class="topic-item" style="background:#f0f7e8; border-radius:12px; padding:20px; margin-bottom:12px; border-left:4px solid #2d6b1a;">
                <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">4. Современное состояние популяции степного сурка в НГПЗ</div>
                <div class="science-text" style="font-size:13px; color:#666;">Исполнитель: <strong>Шалдыбаев М. У.</strong></div>
            </div>
            <div class="topic-item" style="background:#f0f7e8; border-radius:12px; padding:20px; margin-bottom:12px; border-left:4px solid #2d6b1a;">
                <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">5. Естественное возобновление сосны обыкновенной в Наурзумском бору</div>
                <div class="science-text" style="font-size:13px; color:#666;">Исполнитель: <strong>Нурмагенбетов К. С.</strong></div>
            </div>

            <div style="margin-top:20px;">
                <div style="font-size:13px; font-weight:600; color:#1a3a0f; margin-bottom:12px; text-transform:uppercase; letter-spacing:1px;">Договорные исследования с институтами</div>
            </div>
            <div class="topic-item" style="background:#fff8e8; border-radius:12px; padding:20px; margin-bottom:12px; border-left:4px solid #b8860b;">
                <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">6. Популяционная экология, генетика и поведение орлов НГПЗ</div>
                <div class="science-text" style="font-size:13px; color:#666;">Исполнитель: <strong>Брагин Е. А.</strong> Соисполнитель: Тодд Катцнер, Центрально-Азиатская программа общества WWF.</div>
            </div>
            <div class="topic-item" style="background:#fff8e8; border-radius:12px; padding:20px; border-left:4px solid #b8860b;">
                <div style="font-weight:700; color:#1a3a0f; font-size:14px;">7. Составление карт (растительности, почвенной, ландшафтной, карты экосистем нарушенности)</div>
            </div>
        </div>

        {{-- ТАБЛИЦА НИР --}}
        <div class="science-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px; overflow-x:auto;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Перспективный тематический план НИР</h2>
            </div>
            <table class="science-table" style="width:100%; border-collapse:collapse; font-size:13px;">
                <thead>
                    <tr style="background:#1a3a0f;">
                        <th style="padding:12px 16px; text-align:left; color:#a8d878; font-weight:500; width:40px;">№</th>
                        <th style="padding:12px 16px; text-align:left; color:#a8d878; font-weight:500;">Наименование темы</th>
                        <th style="padding:12px 16px; text-align:left; color:#a8d878; font-weight:500; white-space:nowrap;">Сроки</th>
                        <th style="padding:12px 16px; text-align:left; color:#a8d878; font-weight:500;">Исполнитель</th>
                        <th style="padding:12px 16px; text-align:left; color:#a8d878; font-weight:500;">Проведённые исследования</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['1', 'Летопись природы', 'Ежегодно', 'Научный отдел, отдел охраны', 'Регистрация природных процессов и явлений.'],
                        ['2', 'Мониторинг биоразнообразия флоры и растительности НГПЗ', '2011–2015', 'Зейнелова М. А.', 'Анализ изменений биоразнообразия флоры и растительности, рекомендации по снижению отрицательного влияния на экосистемы заповедника.'],
                        ['3', 'Роль заповедника в сохранении редких видов птиц Северо-Тургайского региона', '2011–2015', 'Брагин Е. А.', 'Оценка современного состояния редких видов хищных птиц в регионе и рекомендации по мерам их охраны.'],
                        ['4', 'Современное состояние популяции степного сурка в НГПЗ и на сопредельных территориях', '2011–2015', 'Шалдыбаев М. У.', 'Проведены работы согласно рабочей программе, протяжённость маршрутов свыше 250 км. Учтено 386 жилых нор сурка. Определены ареалы местообитания.'],
                        ['5', 'Естественное возобновление сосны обыкновенной в Наурзумском бору', '2011–2015', 'Нурмаганбетов К. С.', 'Ведение длительного мониторинга естественного возобновления сосны в Наурзумском бору.'],
                        ['6', 'Популяционная экология, генетика и поведение орлов НГПЗ', '2011–2015', 'Брагин Е. А., Тодд Катцнер ЦАП ООДП', 'Изучена экология, генетика и поведение орлов НГПЗ.'],
                        ['7', 'Мониторинг водоплавающих птиц Наурзумского заповедника', '2011–2015', 'Мухамеджанов М. У.', 'Изучение и оценка современного состояния фауны и населения водоплавающих птиц.'],
                    ] as [$num, $tema, $srok, $exec, $result])
                    <tr style="border-bottom:1px solid #f0ead6; transition:background 0.15s;" onmouseover="this.style.background='#f8f6f0'" onmouseout="this.style.background=''">
                        <td style="padding:14px 16px; color:#1a3a0f; font-weight:700; vertical-align:top;">{{ $num }}</td>
                        <td style="padding:14px 16px; color:#333; vertical-align:top;">{{ $tema }}</td>
                        <td style="padding:14px 16px; color:#666; white-space:nowrap; vertical-align:top;">{{ $srok }}</td>
                        <td style="padding:14px 16px; color:#555; vertical-align:top;">{{ $exec }}</td>
                        <td style="padding:14px 16px; color:#555; vertical-align:top;">{{ $result }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ФЛОРА --}}
        <div class="science-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">🌿 Флора и растительность</h2>
            </div>

            {{-- Статы --}}
            <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:14px; margin-bottom:28px;">
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">687</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов высших растений</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">301</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">род растений</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">75</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">семейств</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">12</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов в Красной книге</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">5</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">эндемичных видов</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="color:#a8d878; font-size:24px; font-weight:700; margin-bottom:4px;">44</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">дикого сородича культурных растений</div>
                </div>
            </div>

            <div class="science-text" style="color:#444; font-size:15px; line-height:1.9; margin-bottom:20px;">
                <p>Первый флористический список для территории заповедника был опубликован Б. А. Федченко и И. М. Крашенниковым (1910) — он включал 120 видов растений. В период 1934–1941 гг. в заповеднике впервые были организованы планомерные научно-исследовательские работы. С. С. Левицким был опубликован список растений заповедника, насчитывающий 262 вида.</p>
                <p>Во флоре заповедника отмечено <strong>5 эндемичных видов</strong>: береза киргизская, астрагал Нины, астрагал Кустанайский, тимьян казахстанский, льнянка длинноплодная. А также <strong>5 реликтовых видов</strong>: тонконог жестколистый, ковыль перистый, чий блестящий, кувшинка белая, селитрянка Шобера.</p>
                <p>В <strong>Красную книгу Казахстана</strong> входит 12 видов: береза киргизская, птицемлечник Фишеревского, наголоватка мугоджарская, тюльпан Шренка, тонконог жестколистый, прострел поникающий, прострел желтоватый, тюльпан Биберштейна, тюльпан двухцветковый, тюльпан поникающий, ковыль перистый, ковыль узколистый.</p>
            </div>

            {{-- Типы растительности --}}
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px; margin-top:28px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h3 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:18px; margin:0;">Типы растительности</h3>
            </div>
            <div style="display:flex; flex-direction:column; gap:12px;">
                @foreach([
                    ['🌾', 'Степной тип', 'Ковылковая, красноковыльная, песчаноковыльная, тырсовая и типчаковая формации. Проективное покрытие 40–90%. Наиболее красочны степи весной — цветущие прострелы, тюльпаны Шренка, ирисы, серебристые волны ковылей.'],
                    ['🌲', 'Лесной тип (сосновые леса)', 'Наурзум-Карагай и Терсек-Карагай — островные боры, заходящие далеко на юг в степную зону. Наурзумский бор площадью около 16 тыс. га — самый южный в равнинном степном Казахстане. Встречаются сосны-долгожители возрастом 160–180 лет.'],
                    ['🍃', 'Мелколиственные леса', 'Основные породы — берёза, осина и тополь. Флора березняков богата бореальными видами: папоротники, хмель, черёмуха, боярышник. В заповеднике произрастает два осиново-берёзовых леса — Сыпсын и Бет-Агач.'],
                    ['🌿', 'Кустарниковый тип', 'Заросли по опушкам боров и колков: шиповник, степной миндаль, вишня степная, спирея, лоница татарская, крушина. Можжевельник встречается на щебнистых почвах останцов.'],
                    ['🌱', 'Луговой тип', 'Сообщества в плоских котловинах, вокруг соров, на полянах лесов. Основные формации: костровые, пырейные, вейниковые луга. По берегам озёр — тростниковые заросли.'],
                    ['💧', 'Болота', 'Встречаются в долинах ручьёв, на дне котловин. Осоковые кочкарники, зелёные мхи. Кочки достигают 50 см высоты и 70 см в диаметре.'],
                ] as [$icon, $title, $text])
                <div style="display:flex; gap:16px; padding:18px 20px; background:#f8f6f0; border-radius:10px; align-items:flex-start;">
                    <div style="font-size:24px; flex-shrink:0; margin-top:2px;">{{ $icon }}</div>
                    <div>
                        <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:4px;">{{ $title }}</div>
                        <div class="science-text" style="font-size:13px; color:#555; line-height:1.7;">{{ $text }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ФАУНА --}}
        <div class="science-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">🦅 Фауна и животный мир</h2>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:14px; margin-bottom:28px;">
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="font-size:28px; margin-bottom:8px;">🦊</div>
                    <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">45</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов млекопитающих</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="font-size:28px; margin-bottom:8px;">🦅</div>
                    <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">294</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">вида птиц</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="font-size:28px; margin-bottom:8px;">🐟</div>
                    <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">11</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов рыб</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="font-size:28px; margin-bottom:8px;">🦎</div>
                    <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">6</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов рептилий и амфибий</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="font-size:28px; margin-bottom:8px;">🐛</div>
                    <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">1000+</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов беспозвоночных</div>
                </div>
                <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                    <div style="font-size:28px; margin-bottom:8px;">📋</div>
                    <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">36</div>
                    <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов в Красной книге РК</div>
                </div>
            </div>

            {{-- Рыбы --}}
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h3 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:18px; margin:0;">Рыбы</h3>
            </div>
            <div class="science-text" style="color:#444; font-size:14px; line-height:1.9; margin-bottom:24px;">
                <p>В озёрах и степных речках-карасу водятся 10 видов рыб. Наиболее массовыми являются золотой и серебряный карась (<em>Carassius carassius, Carassius auratus</em>). В большинстве рек обитают также линь, окунь, щука, плотва. В озере Сары-Копа обитает ценный промысловый вид — сазан (<em>Cyprinus carpio</em>). Состав ихтиофауны озёр непостоянен и периодически меняется, следуя многолетним изменениям гидрологического и гидрохимического режима.</p>
            </div>

            {{-- Амфибии --}}
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h3 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:18px; margin:0;">Амфибии и рептилии</h3>
            </div>
            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px;">
                @foreach(['Степная гадюка (Vipera ursini)', 'Прыткая ящерица (Lacerta agilis)', 'Разноцветная ящурка (Eremias arguta)', 'Остромордая лягушка (Rana arvalis)', 'Чесночница (Pelobates fuscus)', 'Зелёная жаба (Bufo viridis)'] as $species)
                <span style="background:#f0f7e8; color:#1a3a0f; font-size:12px; padding:6px 14px; border-radius:20px; border:1px solid #c8e89a;">{{ $species }}</span>
                @endforeach
            </div>

            {{-- Птицы --}}
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h3 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:18px; margin:0;">Птицы</h3>
            </div>
            <div class="science-text" style="color:#444; font-size:14px; line-height:1.9; margin-bottom:16px;">
                <p>Полный список птиц включает <strong>294 вида</strong>. Гнездование доказано для 155 видов, 77 являются пролётными, 40 — редкими залётными, 8 видов прилетают на зимовку. Фауна птиц заповедника составляет <strong>57,2%</strong> от числа всех видов, зарегистрированных в Казахстане.</p>
                <p>Заповедник является ключевой территорией для охраны <strong>орлана-белохвоста</strong> (18 гнездовых пар — до 18,9% от численности в Казахстане), <strong>орла-могильника</strong> (37–40 пар — 5–10% от численности в Казахстане, уникальная гнездовая плотность 191 пара на 1000 кв. км леса), <strong>балобана</strong> (16–20 пар).</p>
                <p>Озёра заповедника — одно из двух мест в мире (второе — дельта Волги), где <strong>белые журавли-стерхи</strong> останавливаются на срок до 2 недель и более на всём протяжении пролётного маршрута.</p>
            </div>

            {{-- Индикаторные виды --}}
            <div style="background:#f0f7e8; border-radius:12px; padding:24px; margin-bottom:24px;">
                <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:16px;">🔍 Индикаторные виды птиц</div>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    @foreach([
                        ['🌲', 'Тетерев', 'Гнездится в лесных массивах, индикатор состояния леса'],
                        ['🦅', 'Орёл-могильник', 'Гнездится в лесных массивах, зависит от состояния кормовых ресурсов'],
                        ['🌾', 'Стрепет', 'Степной вид, индикатор злаковых степей'],
                        ['🌿', 'Журавль-красавка', 'Обитатель полынных и полынно-злаковых степей'],
                        ['💧', 'Серая утка', 'Характеризует состояние озёр, гнездится на пресных водоёмах'],
                        ['🦆', 'Красноголовый нырок', 'Индикатор глубины и солёности водоёмов'],
                        ['🐦', 'Лысуха', 'Очень чувствительна к солёности воды, гнездится только на пресных озёрах'],
                    ] as [$icon, $name, $desc])
                    <div style="display:flex; align-items:center; gap:12px;">
                        <span style="font-size:18px;">{{ $icon }}</span>
                        <span style="font-weight:600; color:#1a3a0f; font-size:13px; min-width:160px;">{{ $name }}</span>
                        <span class="science-text" style="font-size:13px; color:#666;">{{ $desc }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Редкие виды птиц --}}
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h3 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:16px; margin:0;">Редкие виды птиц (Красная книга)</h3>
            </div>
            <div style="margin-bottom:24px;">
                <div style="font-size:12px; color:#666; margin-bottom:8px; font-weight:600;">Гнездящиеся:</div>
                <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:12px;">
                    @foreach(['Кудрявый пеликан','Розовый пеликан','Лебедь-кликун','Савка','Колпица','Серый журавль','Журавль-красавка','Орлан-белохвост','Беркут','Орёл-могильник','Степной орёл','Балобан','Дрофа','Стрепет','Кречетка','Саджа','Филин','Черноголовый хохотун'] as $bird)
                    <span style="background:#1a3a0f; color:#a8d878; font-size:11px; padding:3px 10px; border-radius:20px;">{{ $bird }}</span>
                    @endforeach
                </div>
                <div style="font-size:12px; color:#666; margin-bottom:8px; font-weight:600;">Пролётные:</div>
                <div style="display:flex; flex-wrap:wrap; gap:6px;">
                    @foreach(['Малый лебедь','Краснозобая казарка','Стерх','Скопа','Сапсан','Тонкоклювый кроншнеп','Белоглазая чернеть','Чёрный турпан'] as $bird)
                    <span style="background:#4a7c2f; color:#e8f5d8; font-size:11px; padding:3px 10px; border-radius:20px;">{{ $bird }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Беспозвоночные --}}
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:16px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h3 class="science-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:18px; margin:0;">Беспозвоночные животные</h3>
            </div>
            <div class="science-text" style="color:#444; font-size:14px; line-height:1.9; margin-bottom:16px;">
                <p>В фауне наиболее изученного класса беспозвоночных — насекомых — выявлено свыше <strong>1000 видов</strong>. Встречаются как типичные степные виды, так и виды смежных природных зон — лесные, полупустынные и пустынные.</p>
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:10px; margin-bottom:16px;">
                @foreach([
                    ['Жужелицы (Carabidae)', '~200 видов'],
                    ['Пластинчатоусые (Scarabaeidae)', '89 видов'],
                    ['Долгоносики (Curculionidae)', '~100 видов'],
                    ['Стафилиниды', '~70 видов'],
                    ['Пауки', '~100 видов'],
                    ['Муравьи (Formicidae)', '39 видов'],
                    ['Саранчовые (Acrididae)', '50 видов'],
                    ['Щелкуны', '13 видов'],
                ] as [$name, $count])
                <div style="background:#f8f6f0; border-radius:10px; padding:12px 16px; display:flex; justify-content:space-between; align-items:center;">
                    <span class="science-text" style="font-size:13px; color:#444;">{{ $name }}</span>
                    <span style="font-weight:700; color:#1a3a0f; font-size:13px;">{{ $count }}</span>
                </div>
                @endforeach
            </div>
            <div class="science-text" style="color:#444; font-size:14px; line-height:1.9;">
                <p>На территории заповедника описаны <strong>новые для науки виды беспозвоночных</strong> (Sharkov, Katzner, and Bragina, 2003). Свыше 20 видов включены в список редких для территории бывшего СССР. Обитают редкие степные виды: кузнечик дыбка степная (<em>Saga pedo</em>), оса-сколия степная (<em>Scolia hirta</em>), шмель моховой (<em>Bombus muscorum</em>), ктырь гигантский (<em>Satanas gigas</em>), махаон (<em>Papilio machaon</em>), аполлон (<em>Parnassius apollo</em>).</p>
            </div>
        </div>

    </div>
</div>
@endsection
