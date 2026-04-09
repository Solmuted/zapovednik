@extends('layouts.app')
@section('content')

<style>
.tourism-section { background: #f8f6f0; }
body.dark .tourism-section { background: #0f1f09 !important; }
body.dark .t-card { background: #1a2e0f !important; }
body.dark .t-card-title { color: #c8e89a !important; }
body.dark .t-card-text { color: #8aaa6a !important; }
body.dark .t-nav-card { background: #1a2e0f !important; }
body.dark .t-nav-label { color: #c8e89a !important; }
.t-nav-card { background:#fff; border-radius:16px; padding:28px 16px; text-align:center; text-decoration:none; display:block; box-shadow:0 2px 12px rgba(0,0,0,0.08); border:1.5px solid transparent; transition:transform 0.25s, box-shadow 0.25s, border-color 0.25s; }
.t-nav-card:hover { transform:translateY(-6px); box-shadow:0 12px 32px rgba(0,0,0,0.15); border-color:#2d5a1b; }
body.dark .t-nav-card:hover { border-color:#a8d878 !important; }
.t-nav-label { font-size:13px; font-weight:600; color:#1a3a0f; margin-top:10px; }
</style>

{{-- HERO --}}
<div style="position:relative; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.88));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; flex-direction:column; text-align:center; padding:20px;">
        <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:14px;">Откройте для себя</p>
        <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:50px; margin:0 0 16px; line-height:1.2;">Экологический туризм</h1>
        <p style="color:rgba(255,255,255,0.8); font-size:16px; max-width:560px; margin:0 0 32px;">Уникальные маршруты по дикой природе Наурзумского заповедника</p>
        <a href="#content" style="background:#a8d878; color:#1a3a0f; padding:12px 32px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600; transition:background 0.2s;"
           onmouseover="this.style.background='#c8e89a'" onmouseout="this.style.background='#a8d878'">
            Узнать больше ↓
        </a>
    </div>
</div>

<div id="content" class="tourism-section" style="padding:64px 0 80px;">
    <div class="container">

        {{-- 4 КАРТОЧКИ НАВИГАЦИИ --}}
        <div class="row g-4 justify-content-center mb-5">
            <div class="col-6 col-md-3">
                <a href="/tourism/houses" class="t-nav-card">
                    <div style="font-size:52px;">🏡</div>
                    <div class="t-nav-label">Гостевые дома</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/routes" class="t-nav-card">
                    <div style="font-size:52px;">🗺️</div>
                    <div class="t-nav-label">Эко маршруты</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/camp" class="t-nav-card">
                    <div style="font-size:52px;">⛺</div>
                    <div class="t-nav-label">Эко лагерь</div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="/tourism/rules" class="t-nav-card">
                    <div style="font-size:52px;">📋</div>
                    <div class="t-nav-label">Правила и тарифы</div>
                </a>
            </div>
        </div>

        {{-- ОСНОВНОЙ ТЕКСТ --}}
        <div style="max-width:900px; margin:0 auto; display:flex; flex-direction:column; gap:28px;">

            <div class="t-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07);">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h2 class="t-card-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Эколого-просветительская деятельность</h2>
                </div>
                <div class="t-card-text" style="color:#444; font-size:15px; line-height:1.9;">
                    <p>Работа по экологическому просвещению способствует укреплению авторитета заповедника, помогает любителям природы, связанным с ним, находить единомышленников, друзей и партнеров среди людей, представляющих все группы нашего общества: детей и взрослых, представителей бизнеса и власти, религиозных конфессий и творческой интеллигенции и т.д.</p>
                    <p>Работа по экологическому просвещению в Наурзумском ГПЗ проводится согласно годового плана культурно-просветительских мероприятий, который разрабатывается в начале года и утверждается дирекцией Наурзумского заповедника.</p>
                    <p>Для ведения эколого-просветительской деятельности в заповеднике в 2004 году был создан отдел экологического просвещения. В штате отдела трудятся 5 сотрудников.</p>
                    <div style="background:#f0f7e8; border-left:4px solid #2d5a1b; padding:16px 20px; border-radius:0 8px 8px 0; margin:20px 0;">
                        <p style="margin:0; color:#1a3a0f; font-size:14px; font-style:italic; line-height:1.7;">Приоритетной категорией являются дети, в первую очередь — ученики окрестных школ. На базе заповедника действует экологический кружок, где сотрудники заповедника проводят занятия. Знания, полученные в кружке, дети на практике закрепляют в экологическом лагере.</p>
                    </div>
                    <p>Ежегодно в проведении экопросветительских мероприятиях большое внимание отводится красным природоохранным датам календаря — Дню ВБУ, Дню птиц, Дню земли, Всемирному Дню Охраны Окружающей среды и т.д.</p>
                    <p>Природоохранная акция «Марш парков» проводится на высоком уровне. В рамках акции «Марш парков — 2012» 21.04.2012 был заложен сквер вокруг строящегося Визит-центра, площадью 4,5 тыс. м². В центре сквера фонтан высотой 6 м, центральная дорога асфальтирована, внутри дорожки обложены брусчаткой. Посажено 1000 деревьев, заложены 30 клумб цветников.</p>
                    <p>В Наурзумском районе с 2006 по 2012 годы проведены шесть Фестивалей журавля — как мощное средство по работе с населением. Охвачено 3 страны (Казахстан, Россия, Узбекистан), 6 городов, 11 районов.</p>
                    <p>Большую роль уделяют сотрудники отдела работе со школьниками. Периодически проводятся открытые уроки в детском зале экологического просвещения, информационные рейды по школам, викторины, конкурсы, презентации.</p>
                    <p>На базе заповедника регулярно проходят производственную практику студенты-биологи, экологи ВУЗов г. Астана, г. Кокшетау, г. Костаная, а также студенты по специальностям, связанным с туризмом.</p>
                </div>
            </div>

            <div class="t-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07);">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h2 class="t-card-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Экологический туризм</h2>
                </div>
                <div class="t-card-text" style="color:#444; font-size:15px; line-height:1.9;">
                    <p>Нетронутая природа Наурзумского государственного природного заповедника является общенациональным достоянием. Туризм и отдых дают возможность посетителям получать удовольствие от общения с природой, расширять кругозор, ознакомиться с особенностями местной флоры и фауны, учиться гармоничным отношениям с окружающей средой.</p>
                    <p>Экскурсионно-просветительская деятельность осуществляется путем организации научно-познавательных и экологических экскурсий, а также учебной, пропагандистской, выставочной, музейной, культурно-просветительской и иной работой по вопросам охраны природы и заповедного дела.</p>
                    <p>21 сентября 2012 года состоялось торжественное открытие Визит-центра «Наурзум — таинственная земля». Цель его создания: привить посетителям любовь к природе и родному краю, научить жить в согласии с окружающим миром, пополнить свои экологические и историко-культурные знания.</p>
                    <p>Визит-центр по праву стал эколого-просветительским центром не только для местного населения, но и для жителей и гостей из нашей страны и ближнего, и дальнего зарубежья.</p>
                    <p>В Наурзумском заповеднике кроме 6 экологических троп, утверждённых Комитетом лесного и охотничьего хозяйства МСХ РК 20.03.2008 года №82, дополнительно открыто два маршрута вне территории заповедника. Два многодневных тура разработаны и апробированы для интуристов и соотечественников.</p>

                    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:16px; margin-top:24px;">
                        @foreach([
                            ['🌲','6 экологических троп','Утверждены Комитетом лесного хозяйства МСХ РК'],
                            ['🏛️','Визит-центр','«Наурзум — таинственная земля», открыт в 2012 году'],
                            ['🎓','Студенческая практика','Биологи и экологи ВУЗов Астаны, Кокшетау, Костаная'],
                            ['🌍','Интуристы','Разработаны многодневные туры для иностранных гостей'],
                        ] as [$icon,$title,$desc])
                        <div style="background:#f8f6f0; border-radius:12px; padding:18px;">
                            <div style="font-size:28px; margin-bottom:8px;">{{ $icon }}</div>
                            <div class="t-card-title" style="font-size:13px; font-weight:600; color:#1a3a0f; margin-bottom:4px;">{{ $title }}</div>
                            <div class="t-card-text" style="font-size:12px; color:#666; line-height:1.5;">{{ $desc }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ИСТОРИЧЕСКИЕ ПАМЯТНИКИ --}}
            <div class="t-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07);">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h2 class="t-card-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Исторические памятники</h2>
                </div>
                <p class="t-card-text" style="color:#444; font-size:15px; line-height:1.9; margin-bottom:20px;">На территории заповедника зарегистрировано 6 объектов эпохи неолита, имеющих охранный статус согласно Закона «Об охране и использовании памятников историко-культурного наследия, 1992 г.»:</p>

                <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:24px;">
                    @foreach([
                        ['Курган «Наурзум-1»','У южной окраины пос. Старый Наурзум. Охраняется с 1982 г. Маханджарская культура (7–6 тыс. лет до н.э.)'],
                        ['Курган «Наурзум-2»','В 1,2 км к юго-востоку от пос. Старый Наурзум. Охраняется с 1982 г. Маханджарская культура'],
                        ['Курган «Наурзум-3»','В 3 км к югу от пос. Старый Наурзум. Охраняется с 1982 г. Маханджарская культура'],
                        ['Поселение «Солёное Озеро-1»','В 0,5 км к западу от пос. Старый Наурзум. Охраняется с 1982 г. Терсекская культура (3–2 тыс. до н.э.)'],
                        ['Стоянка «Солёное Озеро-2»','В 0,5 км к западу от пос. Старый Наурзум. Охраняется с 1982 г. Маханджарская культура'],
                        ['Стоянка «Терсек-Карагай»','В 40 км на северо-запад от с. Караменды. Поздний энеолит. Терсекская культура'],
                    ] as [$name,$desc])
                    <div style="display:flex; gap:12px; padding:12px 16px; background:#f8f6f0; border-radius:8px; align-items:flex-start;">
                        <span style="font-size:18px; flex-shrink:0;">🏺</span>
                        <div>
                            <div class="t-card-title" style="font-size:14px; font-weight:600; color:#1a3a0f; margin-bottom:2px;">{{ $name }}</div>
                            <div class="t-card-text" style="font-size:13px; color:#666;">{{ $desc }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <p class="t-card-text" style="color:#444; font-size:14px; line-height:1.8;">Маханджарская культура была открыта в 1978 году археологом В. Н. Логвиным. Маханджарские сосуды наиболее древние из известных в Казахстане. На стоянке Соленое Озеро 2 были собраны фрагменты керамики, из которых удалось склеить три целых сосуда маханджарского типа.</p>
                <p class="t-card-text" style="color:#444; font-size:14px; line-height:1.8;">Тройное сарматское погребение (костяки мужчины, женщины и ребёнка) датируется I–II вв. н.э. (среднесарматская культура). Курган обнаружен в 1976 г. на окраине пос. Наурзум.</p>
            </div>

            {{-- МЕСТА САКРАЛЬНОГО ЗНАЧЕНИЯ --}}
            <div style="background:#1a3a0f; border-radius:16px; padding:36px;">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
                    <div style="width:48px; height:3px; background:#a8d878; border-radius:2px;"></div>
                    <h2 style="font-family:'Playfair Display',serif; color:#a8d878; font-size:20px; margin:0;">Места сакрального значения</h2>
                </div>
                <p style="color:rgba(255,255,255,0.75); font-size:14px; line-height:1.8; margin-bottom:16px;">На территории заповедника имеются святые могилы, к которым стекается большое количество паломников. Местное население и жители соседних областей приезжают в надежде на исцеление от тяжёлых заболеваний:</p>
                <div style="display:flex; flex-wrap:wrap; gap:10px;">
                    @foreach(['Туркибай ата','Мешитбай ата','Курдилеут ата','Тилемыс ата','Коянак аже'] as $name)
                    <span style="background:rgba(168,216,120,0.15); border:1px solid rgba(168,216,120,0.3); color:#a8d878; padding:6px 14px; border-radius:20px; font-size:13px;">⚜️ {{ $name }}</span>
                    @endforeach
                </div>
            </div>

        </div>

            

        </div>
    </div>
</div>

@endsection
