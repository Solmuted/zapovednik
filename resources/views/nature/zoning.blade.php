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
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">🗺️ Зонирование</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">📅 16 декабря 2016</div>
        </div>
    </div>
</div>

<div class="nature-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        {{-- ПОКАЗАТЕЛИ --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:14px; margin-bottom:32px;">
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🌿</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">191 381 га</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Общая площадь заповедника</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🛡️</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">116 726 га</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Охранная зона</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">📍</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">3</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">Участка заповедника</div>
            </div>
            <div style="background:#1a3a0f; border-radius:12px; padding:20px; text-align:center;">
                <div style="font-size:28px; margin-bottom:8px;">🏙️</div>
                <div style="color:#a8d878; font-size:20px; font-weight:700; margin-bottom:4px;">190 км</div>
                <div style="color:rgba(255,255,255,0.7); font-size:12px;">К югу от Костаная</div>
            </div>
        </div>

        {{-- ТЕКСТ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">О зонировании</h2>
            </div>
            <div class="nature-text" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Территория Наурзумского заповедника состоит из <strong>трёх участков</strong>, располагающихся на расстоянии от 9 до 14 км друг от друга. Заповедник расположен на территории Наурзумского и Аулиекольского районов Костанайской области, в 190 км к югу от Костаная.</p>
            </div>
        </div>

        {{-- УЧАСТКИ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Участки заповедника</h2>
            </div>
            <div style="display:flex; flex-direction:column; gap:16px;">

                <div style="border-radius:12px; overflow:hidden; border:1.5px solid #e0ddd5;">
                    <div style="background:#1a3a0f; padding:16px 24px; display:flex; align-items:center; justify-content:space-between;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <span style="font-size:24px;">🌲</span>
                            <span style="color:#fff; font-weight:700; font-size:16px;">Наурзум</span>
                        </div>
                        <span style="background:#a8d878; color:#1a3a0f; font-weight:700; font-size:13px; padding:4px 14px; border-radius:20px;">139 714 га</span>
                    </div>
                    <div class="nature-text" style="padding:20px 24px; font-size:14px; color:#555; line-height:1.8;">
                        Системы пресных и солёных озёр с заливными злаковыми лугами и галофитными сообществами, уникальный Наурзумский бор на крупнобугристых эоловых песках, степная речка Аккансай, различные типы степей (разнотравно-песчаноковыльные, кустарниково-разнотравно-красноковыльные, типчаково-ковыльные, комплексные), колковые березняки и осинники, участки плато.
                    </div>
                </div>

                <div style="border-radius:12px; overflow:hidden; border:1.5px solid #e0ddd5;">
                    <div style="background:#2d6b1a; padding:16px 24px; display:flex; align-items:center; justify-content:space-between;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <span style="font-size:24px;">🏔️</span>
                            <span style="color:#fff; font-weight:700; font-size:16px;">Сыпсын</span>
                        </div>
                        <span style="background:#a8d878; color:#1a3a0f; font-weight:700; font-size:13px; padding:4px 14px; border-radius:20px;">38 720 га</span>
                    </div>
                    <div class="nature-text" style="padding:20px 24px; font-size:14px; color:#555; line-height:1.8;">
                        Мелколиственные колковые леса, сухие луга, разнотравно-песчаноковыльные и разнотравно-песчаноковыльно-красноковыльные степи, небольшие заболоченные озёра и галофитные сообщества в пойме реки Наурзум-карасу.
                    </div>
                </div>

                <div style="border-radius:12px; overflow:hidden; border:1.5px solid #e0ddd5;">
                    <div style="background:#4a7c2f; padding:16px 24px; display:flex; align-items:center; justify-content:space-between;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <span style="font-size:24px;">🌾</span>
                            <span style="color:#fff; font-weight:700; font-size:16px;">Терсек</span>
                        </div>
                        <span style="background:#a8d878; color:#1a3a0f; font-weight:700; font-size:13px; padding:4px 14px; border-radius:20px;">12 947 га</span>
                    </div>
                    <div class="nature-text" style="padding:20px 24px; font-size:14px; color:#555; line-height:1.8;">
                        Одноимённый колковый сосновый бор, склоновые варианты зональных типчаково-ковылковых степей, кустарниково-разнотравно-красноковыльные и типчаково-ковыльные степи, галофитные сообщества в долине реки Дана-Бике.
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
            @foreach([['/nature/climate','🌤️','Климат'],['/nature/relief','⛰️','Рельеф'],['/nature/geology','🌵','Геология'],['/nature/hydrography','💧','Гидрография'],['/nature/soils','🌱','Почвы'],['/nature/flora','🌸','Флора'],['/nature/fauna','🦌','Фауна']] as [$url,$icon,$label])
            <a href="{{ $url }}" class="nature-sub-card">
                <div style="font-size:24px; margin-bottom:6px;">{{ $icon }}</div>
                <div style="font-size:12px; font-weight:600; color:#1a3a0f;">{{ $label }}</div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
