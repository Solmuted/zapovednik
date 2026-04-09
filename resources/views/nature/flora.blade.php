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
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">🌸 Флора</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">📅 18 июля 2016</div>
        </div>
    </div>
</div>

<div class="nature-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        {{-- ПОКАЗАТЕЛИ --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:14px; margin-bottom:32px;">
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌿</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">687</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов высших растений</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">⭐</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">5</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">эндемичных видов</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🏛️</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">5</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">реликтовых видов</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">📖</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">5</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов в Красной книге РК</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌱</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">44</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">дикого сородича культурных растений</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🛡️</div>
                <div style="color:#a8d878; font-size:22px; font-weight:700; margin-bottom:4px;">125</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">видов требуют охраны (18%)</div>
            </div>
        </div>

        {{-- ОСНОВНОЙ ТЕКСТ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">О флоре</h2>
            </div>
            <div class="nature-text" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Растительный мир заповедника включает <strong>687 видов высших растений</strong> — исключительно много для степной зоны. Сосновые леса Наурзумского бора являются <strong>реликтовыми</strong>, сохранившимися в малоизменённом виде с третичного или начала четвертичного периода.</p>
                <p>Во флоре наблюдается присутствие элементов как северной бореальной, так и южной флоры. В Красную книгу Казахстана входит <strong>5 видов</strong>, а особой охраны требуют <strong>125 видов</strong> — 18% флоры.</p>
            </div>
        </div>

        {{-- ОСОБЫЕ ВИДЫ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Особые виды растений</h2>
            </div>
            <div style="display:flex; flex-direction:column; gap:14px;">

                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #1a3a0f;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:10px;">⭐ Эндемики (5 видов)</div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach(['Берёза киргизская','Астрагал Нины','Астрагал Кустанайский','Тимьян казахстанский','Льнянка длинноплодная'] as $v)
                        <span style="background:#1a3a0f; color:#a8d878; font-size:12px; padding:4px 12px; border-radius:20px;">{{ $v }}</span>
                        @endforeach
                    </div>
                </div>

                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #2d6b1a;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:10px;">🏛️ Реликтовые виды (5 видов)</div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach(['Тонконог жестколистый','Ковыль перистый','Чий блестящий','Кувшинка белая','Селитрянка Шобера'] as $v)
                        <span style="background:#2d6b1a; color:#e8f5d8; font-size:12px; padding:4px 12px; border-radius:20px;">{{ $v }}</span>
                        @endforeach
                    </div>
                </div>

                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #4a7c2f;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:10px;">📖 Красная книга Казахстана (5 видов)</div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach(['Берёза киргизская','Росянка круглолистная','Наголоватка мугоджарская','Тюльпан Шренка','Тонконог жёстколистый'] as $v)
                        <span style="background:#c8440a; color:#fff; font-size:12px; padding:4px 12px; border-radius:20px;">{{ $v }}</span>
                        @endforeach
                    </div>
                </div>

                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #1a3a0f;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:10px;">🌿 Древние элементы болотно-лесной флоры</div>
                    <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7;">Телиптерис болотный, крапива двудомная, хмель обыкновенный, паслён горько-сладкий; бореальные виды: хвощ зимний, осока двухтычинковая, пушица стройная, белозор болотный, черёмуха обыкновенная.</div>
                </div>

                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #2d6b1a;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:10px;">🌳 На южной границе ареала</div>
                    <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7;">Маттеукция страусоперовая, можжевельник обыкновенный, смородина каменная, астра альпийская, астра алтайская.</div>
                </div>

                <div style="padding:20px 24px; background:#f0f7e8; border-radius:12px; border-left:4px solid #4a7c2f;">
                    <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:10px;">🌾 Дикие сородичи культурных растений (44 вида)</div>
                    <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7;">В том числе 6 редких: тимофеевка луговая, боярышник алтайский, земляника зелёная, клевер лупиновый, лён многолетний, лён бледноцветный, лох остроплодный.</div>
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
            @foreach([['/nature/climate','🌤️','Климат'],['/nature/relief','⛰️','Рельеф'],['/nature/geology','🌵','Геология'],['/nature/hydrography','💧','Гидрография'],['/nature/zoning','🗺️','Зонирование'],['/nature/soils','🌱','Почвы'],['/nature/fauna','🦌','Фауна']] as [$url,$icon,$label])
            <a href="{{ $url }}" class="nature-sub-card">
                <div style="font-size:24px; margin-bottom:6px;">{{ $icon }}</div>
                <div style="font-size:12px; font-weight:600; color:#1a3a0f;">{{ $label }}</div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
