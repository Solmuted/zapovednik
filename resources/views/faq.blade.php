@extends('layouts.app')
@section('content')

<style>
.faq-section { background: #f8f6f0; }
body.dark .faq-section { background: #0f1f09 !important; }

.faq-item {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e8e0d0;
    overflow: hidden;
    transition: box-shadow 0.2s;
}
.faq-item:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
body.dark .faq-item { background: #1a2e0f !important; border-color: #2d5a1b !important; }

.faq-question {
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
    user-select: none;
    gap: 16px;
}
.faq-question-text {
    font-size: 15px;
    font-weight: 500;
    color: #1a3a0f;
    line-height: 1.5;
}
body.dark .faq-question-text { color: #c8e89a !important; }

.faq-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #eaf3de;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    transition: transform 0.3s, background 0.2s;
    color: #1a3a0f;
}
body.dark .faq-icon { background: #152e0c !important; color: #a8d878 !important; }

.faq-answer {
    display: none;
    padding: 0 24px 20px;
    font-size: 14px;
    color: #555;
    line-height: 1.8;
    border-top: 1px solid #f0ead6;
    padding-top: 16px;
}
body.dark .faq-answer { color: #8aaa6a !important; border-color: #2d5a1b !important; }

.faq-item.open .faq-icon { transform: rotate(45deg); background: #1a3a0f; color: #fff; }
body.dark .faq-item.open .faq-icon { background: #2d5a1b !important; color: #fff !important; }
.faq-item.open .faq-answer { display: block; }

.faq-category-title {
    font-family: 'Playfair Display', serif;
    color: #1a3a0f;
    font-size: 20px;
    margin-bottom: 16px;
    margin-top: 40px;
    display: flex;
    align-items: center;
    gap: 12px;
}
body.dark .faq-category-title { color: #c8e89a !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:260px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:rgba(10,30,5,0.7);"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; flex-direction:column; text-align:center; padding:20px;">
        <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Ответы на вопросы</p>
        <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:42px; margin:0;">Частые вопросы</h1>
    </div>
</div>

<div class="faq-section" style="padding:64px 0 80px;">
    <div class="container" style="max-width:800px;">

        {{-- Поиск --}}
        <div style="margin-bottom:40px; position:relative;">
            <input type="text" id="faq-search" placeholder="Поиск по вопросам..."
                   oninput="filterFaq(this.value)"
                   style="width:100%; padding:14px 20px 14px 48px; border:1.5px solid #e8e0d0; border-radius:12px; font-size:15px; outline:none; background:#fff; color:#333; transition:border-color 0.2s;"
                   onfocus="this.style.borderColor='#1a3a0f'" onblur="this.style.borderColor='#e8e0d0'">
            <span style="position:absolute; left:16px; top:50%; transform:translateY(-50%); font-size:18px; pointer-events:none;">🔍</span>
        </div>

        {{-- КАТЕГОРИЯ 1 --}}
        <div class="faq-category-title">
            <span style="font-size:24px;">🌿</span> Общие вопросы
        </div>
        <div style="display:flex; flex-direction:column; gap:10px;" class="faq-group">

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Что такое Наурзумский заповедник?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Наурзумский государственный природный заповедник — особо охраняемая природная территория в Костанайской области Казахстана. Основан в 1931 году. Входит в список Всемирного наследия ЮНЕСКО как часть объекта «Сарыарка — степи и озёра Северного Казахстана».
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Где находится заповедник?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Заповедник расположен в Наурзумском районе Костанайской области Республики Казахстан, примерно в 200 км к югу от города Костанай.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Какова площадь заповедника?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Общая площадь заповедника составляет около 191 381 гектара. Территория включает три отдельных массива: Наурзумский, Сыпсынский и Терсекский.
                </div>
            </div>

        </div>

        {{-- КАТЕГОРИЯ 2 --}}
        <div class="faq-category-title">
            <span style="font-size:24px;">🗺️</span> Туризм и посещение
        </div>
        <div style="display:flex; flex-direction:column; gap:10px;" class="faq-group">

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Можно ли посетить заповедник?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Да, заповедник открыт для посещения в рамках экологического туризма. Для входа необходимо получить разрешение в администрации заповедника. Самостоятельное посещение строго запрещено — только в сопровождении экскурсовода.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Какие маршруты доступны для туристов?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Для туристов доступны несколько экологических маршрутов: «Ак Сыпсын», «Терсек», «Наурзумский бор». Каждый маршрут рассчитан на разный уровень физической подготовки и проходит через уникальные природные объекты.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Есть ли места для ночлега?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Да, на территории заповедника есть гостевые дома и экологический лагерь. Бронирование осуществляется через администрацию заповедника по телефону или электронной почте.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Когда лучше всего посещать заповедник?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Лучшее время для посещения — весна (апрель–май) и осень (сентябрь–октябрь). Весной можно наблюдать за перелётными птицами и цветением степи. Осенью — за журавлями и осенними пейзажами.
                </div>
            </div>

        </div>

        {{-- КАТЕГОРИЯ 3 --}}
        <div class="faq-category-title">
            <span style="font-size:24px;">🦅</span> Животные и природа
        </div>
        <div style="display:flex; flex-direction:column; gap:10px;" class="faq-group">

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Какие редкие животные обитают в заповеднике?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    В заповеднике обитают многие редкие виды, занесённые в Красную книгу: степной орёл, журавль-красавка, дрофа, сайгак, корсак и другие. Всего на территории зафиксировано более 300 видов птиц и 40 видов млекопитающих.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Можно ли фотографировать животных?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Фотосъёмка для личных целей разрешена. Для коммерческой или научной фотосъёмки необходимо получить специальное разрешение от администрации заповедника.
                </div>
            </div>

        </div>

        {{-- КАТЕГОРИЯ 4 --}}
        <div class="faq-category-title">
            <span style="font-size:24px;">📋</span> Правила и разрешения
        </div>
        <div style="display:flex; flex-direction:column; gap:10px;" class="faq-group">

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Что запрещено на территории заповедника?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    На территории заповедника строго запрещены: охота и рыболовство, сбор растений и грибов, разведение костров вне отведённых мест, въезд на личном транспорте без разрешения, шум и громкая музыка, оставление мусора.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    <span class="faq-question-text">Как получить разрешение на посещение?</span>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    Для получения разрешения необходимо обратиться в администрацию заповедника по телефону 8 777 268 03 05 или по электронной почте info@naurzum.kz. Заявку рекомендуется подавать не менее чем за 3–5 дней до планируемого визита.
                </div>
            </div>

        </div>

        {{-- Не нашёл ответ --}}
        <div style="margin-top:48px; background:#1a3a0f; border-radius:16px; padding:36px; text-align:center;">
            <div style="font-size:36px; margin-bottom:16px;">💬</div>
            <h3 style="font-family:'Playfair Display',serif; color:#fff; font-size:22px; margin-bottom:12px;">Не нашли ответ?</h3>
            <p style="color:rgba(255,255,255,0.7); font-size:14px; margin-bottom:24px;">Напишите нам или позвоните — мы с радостью поможем</p>
            <a href="/contacts"
               style="display:inline-block; background:#a8d878; color:#1a3a0f; padding:12px 32px; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600; transition:background 0.2s;"
               onmouseover="this.style.background='#c8e89a'" onmouseout="this.style.background='#a8d878'">
                Связаться с нами →
            </a>
        </div>

    </div>
</div>

<script>
function toggleFaq(item) {
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item.open').forEach(el => el.classList.remove('open'));
    if (!isOpen) item.classList.add('open');
}

function filterFaq(query) {
    const q = query.toLowerCase();
    document.querySelectorAll('.faq-item').forEach(item => {
        const text = item.querySelector('.faq-question-text').textContent.toLowerCase();
        const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
        item.style.display = (text.includes(q) || answer.includes(q)) ? 'block' : 'none';
    });
    document.querySelectorAll('.faq-category-title').forEach(title => {
        const group = title.nextElementSibling;
        const visible = [...group.querySelectorAll('.faq-item')].some(i => i.style.display !== 'none');
        title.style.display = visible ? 'flex' : 'none';
    });
}
</script>

@endsection
