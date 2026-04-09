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
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">🦌 Фауна</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">📅 18 июля 2016</div>
        </div>
    </div>
</div>

<div class="nature-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        {{-- ПОКАЗАТЕЛИ --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(140px,1fr)); gap:14px; margin-bottom:32px;">
            <div style="background:#1a3a0f; border-radius:12px; padding:18px; text-align:center;">
                <div style="font-size:26px; margin-bottom:6px;">🦅</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">282</div>
                <div style="color:rgba(255,255,255,0.7); font-size:11px;">вида птиц</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:18px; text-align:center;">
                <div style="font-size:26px; margin-bottom:6px;">🦊</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">44</div>
                <div style="color:rgba(255,255,255,0.7); font-size:11px;">вида млекопитающих</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:18px; text-align:center;">
                <div style="font-size:26px; margin-bottom:6px;">🐟</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">10</div>
                <div style="color:rgba(255,255,255,0.7); font-size:11px;">видов рыб</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:18px; text-align:center;">
                <div style="font-size:26px; margin-bottom:6px;">🦎</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">6</div>
                <div style="color:rgba(255,255,255,0.7); font-size:11px;">видов рептилий и амфибий</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:18px; text-align:center;">
                <div style="font-size:26px; margin-bottom:6px;">🐦</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">158</div>
                <div style="color:rgba(255,255,255,0.7); font-size:11px;">гнездящихся видов птиц</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:18px; text-align:center;">
                <div style="font-size:26px; margin-bottom:6px;">📖</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">44</div>
                <div style="color:rgba(255,255,255,0.7); font-size:11px;">редких вида птиц</div>
            </div>
        </div>

        {{-- ПТИЦЫ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">🦅 Птицы</h2>
            </div>
            <div class="nature-text" style="color:#444; font-size:15px; line-height:1.9; margin-bottom:24px;">
                <p>Фауна заповедника очень разнообразна. Наиболее богата орнитофауна — <strong>282 вида</strong>, в том числе 158 гнездящихся. Наурзумские озёра с древних времён служили <strong>перевалочным пунктом</strong> на пути движения многих видов птиц, зимовавших в Иране, Индии, Средней Азии, по Тургайскому перелётному пути.</p>
            </div>
            <div style="display:flex; flex-direction:column; gap:12px;">
                @foreach([
                    ['🌾','Степные виды','Полевой и белокрылый жаворонки, чёрный жаворонок, полевой конёк, обыкновенная каменка, стрепет, степной лунь, кречетка, журавль-красавка, степной орёл.'],
                    ['💧','Виды у озёр и западин','Жёлтая трясогузка, черноголовый чекан, бормотушка, перепел, серая куропатка, луговой лунь, большой кроншнеп.'],
                    ['🌲','Лесные виды','Тетерев, большой пёстрый дятел, иволга, вяхирь, обыкновенная горлица, большая синица, обыкновенная горихвостка, лесной конёк, чёрный стриж.'],
                    ['🦅','Хищные птицы (28 видов, 18 гнездятся)','Орлы: беркут, могильник, степной. Луни: степной, луговой, болотный. Соколы: балобан, чеглок, дербник, пустельги, кобчик. Орлан-белохвост, канюк, курганник, чёрный коршун, ястребы.'],
                ] as [$icon,$title,$desc])
                <div style="display:flex; gap:14px; padding:16px 20px; background:#f0f7e8; border-radius:10px; align-items:flex-start;">
                    <span style="font-size:22px; flex-shrink:0;">{{ $icon }}</span>
                    <div>
                        <div style="font-weight:700; color:#1a3a0f; font-size:13px; margin-bottom:4px;">{{ $title }}</div>
                        <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7;">{{ $desc }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Водоплавающие --}}
            <div style="margin-top:20px; padding:20px 24px; background:#f8f6f0; border-radius:12px; border-left:4px solid #1a3a0f;">
                <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:10px;">🦢 Водоплавающие птицы</div>
                <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7; margin-bottom:10px;">В годы наполнения озёр — район массового гнездования. Наиболее многочисленны: лысуха, красноголовый нырок, серая утка, шилохвость, кряква, чирок-трескунок, широконоска. С 1981 года гнездятся кудрявые пеликаны, с 1984 года — розовые.</div>
                <div style="display:flex; flex-wrap:wrap; gap:6px;">
                    @foreach(['Лысуха','Красноголовый нырок','Серая утка','Шилохвость','Кряква','Чирок-трескунок','Большая поганка','Серощёкая поганка','Озёрная чайка','Серебристая чайка','Речная крачка','Кудрявый пеликан','Розовый пеликан','Большой баклан','Серая цапля','Большая белая цапля'] as $bird)
                    <span style="background:#1a3a0f; color:#a8d878; font-size:11px; padding:3px 10px; border-radius:20px;">{{ $bird }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- МЛЕКОПИТАЮЩИЕ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">🦊 Млекопитающие</h2>
            </div>
            <div class="nature-text" style="color:#444; font-size:15px; line-height:1.9; margin-bottom:20px;">
                <p>Из 44 видов млекопитающих постоянно обитают <strong>42 вида</strong>. По числу видов млекопитающие составляют <strong>24,7%</strong> от всей териофауны Казахстана.</p>
            </div>
            <div style="display:flex; flex-direction:column; gap:12px;">
                @foreach([
                    ['🌲','Лесные виды','Лось, сибирская косуля, рысь, белка обыкновенная, обыкновенный ёж, заяц-беляк, барсук, горностай, ласка, лесная куница, енотовидная собака.'],
                    ['🌾','Степные виды','Степной сурок-байбак, суслик-песчаник, большой и малый суслики, хомяк, степная мышовка, полёвки, хомячки, ушастый ёж, тушканчики, заяц-русак, степной хорёк, корсак, лисица, волк.'],
                    ['💧','Виды у водоёмов','Водяная полёвка, ондатра, лесная мышь, узкочерепная полёвка, полёвка-экономка, мышь-малютка, бурозубки.'],
                    ['🏆','Промысловые виды','Лось, косуля, кабан, сурок. Из хищников: волк, лисица, корсак, рысь, степной хорёк, горностай, ласка, барсук.'],
                ] as [$icon,$title,$desc])
                <div style="display:flex; gap:14px; padding:16px 20px; background:#f0f7e8; border-radius:10px; align-items:flex-start;">
                    <span style="font-size:22px; flex-shrink:0;">{{ $icon }}</span>
                    <div>
                        <div style="font-weight:700; color:#1a3a0f; font-size:13px; margin-bottom:4px;">{{ $title }}</div>
                        <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7;">{{ $desc }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- РЕПТИЛИИ, РЫБЫ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">🦎 Рептилии, амфибии и рыбы</h2>
            </div>
            <div style="display:flex; flex-direction:column; gap:14px;">
                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #1a3a0f;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:10px;">🦎 Пресмыкающиеся и земноводные (6 видов)</div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach(['Степная гадюка','Прыткая ящерица','Разноцветная ящурка','Остромордая лягушка','Чесночница','Зелёная жаба'] as $v)
                        <span style="background:#f5f1e8; color:#1a3a0f; font-size:12px; padding:5px 12px; border-radius:20px; border:1px solid #c8e89a;">{{ $v }}</span>
                        @endforeach
                    </div>
                </div>
                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #2d6b1a;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:8px;">🐟 Рыбы (10 видов)</div>
                    <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7; margin-bottom:10px;">Наиболее распространены золотой и серебряный карась. В реках: линь, окунь, щука, плотва. В годы высокой обводнённости — также сазан, елец и пелядь.</div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach(['Золотой карась','Серебряный карась','Линь','Окунь','Щука','Плотва','Озёрный гольян','Сазан','Елец','Пелядь'] as $v)
                        <span style="background:#f5f1e8; color:#1a3a0f; font-size:12px; padding:5px 12px; border-radius:20px; border:1px solid #c8e89a;">{{ $v }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ДРУГИЕ РАЗДЕЛЫ --}}
        <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
            <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
            <span style="font-size:11px; color:#4a7c2f; letter-spacing:3px; text-transform:uppercase;">Другие разделы</span>
            <div style="flex:1; height:1px; background:#e8e0d0;"></div>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(130px,1fr)); gap:10px;">
            @foreach([['/nature/climate','🌤️','Климат'],['/nature/relief','⛰️','Рельеф'],['/nature/geology','🌵','Геология'],['/nature/hydrography','💧','Гидрография'],['/nature/zoning','🗺️','Зонирование'],['/nature/soils','🌱','Почвы'],['/nature/flora','🌸','Флора']] as [$url,$icon,$label])
            <a href="{{ $url }}" class="nature-sub-card">
                <div style="font-size:24px; margin-bottom:6px;">{{ $icon }}</div>
                <div style="font-size:12px; font-weight:600; color:#1a3a0f;">{{ $label }}</div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
