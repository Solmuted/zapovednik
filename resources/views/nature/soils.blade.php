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
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">🌱 Почвы</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">📅 16 декабря 2016</div>
        </div>
    </div>
</div>

<div class="nature-section" style="padding:56px 0 80px;">
    <div class="container" style="max-width:900px;">

        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">О почвах</h2>
            </div>
            <div class="nature-text" style="color:#444; font-size:15px; line-height:1.9;">
                <p>Территория заповедника относится к <strong>Казахстанской сухостепной провинции тёмно-каштановых и каштановых почв</strong>. Однако для неё характерно значительное разнообразие почвенного покрова, выражающееся в различии почв по механическому составу, степени увлажнения и засолённости.</p>
            </div>
        </div>

        {{-- ТИПЫ ПОЧВ --}}
        <div class="nature-card" style="background:#fff; border-radius:16px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,0.07); margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h2 class="nature-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; margin:0;">Типы почв по зонам</h2>
            </div>
            <div style="display:flex; flex-direction:column; gap:14px;">
                @foreach([
                    ['🏔️','Плоские водоразделы вокруг Тургайской ложбины','Тёмно-каштановые суглинистые и тяжело-суглинистые почвы с широким распространением солонцовых почв в комплексе с солончаковатыми солонцами.','#e8f5d8'],
                    ['🌾','Денудационно-аккумулятивные супесчаные равнины','Тёмно-каштановые песчаные и супесчаные почвы. Занимают большую часть современной территории заповедника.','#d8edcc'],
                    ['🌲','Наурзумский бор (под лесной растительностью)','Дерново-боровые почвы. Развиты под сосновыми лесами на крупнобугристых эоловых песках.','#c8e0bc'],
                    ['💧','Тургайская ложбина (вокруг озёр Сарымоин и Аксуат)','Лугово-каштановые и луговые почвы в комплексе с солончаками.','#b8d4aa'],
                ] as [$icon, $zone, $desc, $bg])
                <div style="display:flex; gap:16px; padding:20px; background:{{ $bg }}; border-radius:12px; border-left:4px solid #1a3a0f; align-items:flex-start;">
                    <span style="font-size:28px; flex-shrink:0;">{{ $icon }}</span>
                    <div>
                        <div style="font-weight:700; color:#1a3a0f; font-size:14px; margin-bottom:6px;">{{ $zone }}</div>
                        <div class="nature-text" style="font-size:13px; color:#555; line-height:1.7;">{{ $desc }}</div>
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
            @foreach([['/nature/climate','🌤️','Климат'],['/nature/relief','⛰️','Рельеф'],['/nature/geology','🌵','Геология'],['/nature/hydrography','💧','Гидрография'],['/nature/zoning','🗺️','Зонирование'],['/nature/flora','🌸','Флора'],['/nature/fauna','🦌','Фауна']] as [$url,$icon,$label])
            <a href="{{ $url }}" class="nature-sub-card">
                <div style="font-size:24px; margin-bottom:6px;">{{ $icon }}</div>
                <div style="font-size:12px; font-weight:600; color:#1a3a0f;">{{ $label }}</div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
