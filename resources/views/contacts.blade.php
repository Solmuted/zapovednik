@extends('layouts.app')
@section('content')

<style>
body:not(.dark) table tbody tr:hover {
    background: #f0ead6 !important;
}
body.dark table tbody tr:hover {
    background: #243d15 !important;
}
body.dark table tbody tr {
    background: #1a2e0f !important;
}
.contacts-section { background: #f8f6f0; }
body.dark .contacts-section { background: #0f1f09 !important; }
body.dark .contacts-card { background: #1a2e0f !important; border-color: #2d5a1b !important; }
body.dark .contacts-label { color: #6a9a4a !important; }
body.dark .contacts-value { color: #c8e89a !important; }
body.dark .contacts-title { color: #c8e89a !important; }
body.dark .schedule-row { border-color: #2d5a1b !important; }
body.dark table th { background: #152e0c !important; color: #a8d878 !important; }
body.dark table td { color: #c8e89a !important; border-color: #2d5a1b !important; }
body.dark .table-wrapper { background: #1a2e0f !important; border-color: #2d5a1b !important; }
</style>

{{-- HERO --}}
<div style="position:relative; height:280px; overflow:hidden; margin-top:-72px;">
    <img src="/images/slide_00005.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;">
    <div style="position:absolute; inset:0; background:rgba(10,30,5,0.65);"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; flex-direction:column; text-align:center; padding:20px;">
        <p style="color:#a8d878; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Связаться с нами</p>
        <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:42px; margin:0;">Контакты</h1>
    </div>
</div>

<div class="contacts-section" style="padding:64px 0 80px;">
    <div class="container" style="max-width:1000px;">

        {{-- КАРТОЧКИ КОНТАКТОВ --}}
        <div class="row g-4 mb-5">

            <div class="col-md-4">
                <div class="contacts-card" style="background:#fff; border-radius:16px; padding:28px; border:1px solid #e8e0d0; height:100%; text-align:center;">
                    <div style="width:56px; height:56px; background:#1a3a0f; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:24px;">📍</div>
                    <div class="contacts-label" style="font-size:11px; color:#888; letter-spacing:2px; text-transform:uppercase; margin-bottom:8px;">Адрес</div>
                    <div class="contacts-value" style="color:#1a3a0f; font-size:15px; font-weight:500; line-height:1.6;">Наурзумский район,<br>Костанайская область,<br>Казахстан</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contacts-card" style="background:#1a3a0f; border-radius:16px; padding:28px; border:1px solid #2d5a1b; height:100%; text-align:center;">
                    <div style="width:56px; height:56px; background:rgba(168,216,120,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:24px;">📞</div>
                    <div style="font-size:11px; color:#a8d878; letter-spacing:2px; text-transform:uppercase; margin-bottom:8px;">Телефоны</div>
                    <div style="color:#fff; font-size:15px; font-weight:500; line-height:2;">
                        <a href="tel:87772680305" style="color:#a8d878; text-decoration:none; display:block;">8 777 268 03 05</a>
                        <a href="tel:87762073674" style="color:#a8d878; text-decoration:none; display:block;">8 776 207 36 74</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contacts-card" style="background:#fff; border-radius:16px; padding:28px; border:1px solid #e8e0d0; height:100%; text-align:center;">
                    <div style="width:56px; height:56px; background:#1a3a0f; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:24px;">✉️</div>
                    <div class="contacts-label" style="font-size:11px; color:#888; letter-spacing:2px; text-transform:uppercase; margin-bottom:8px;">Email</div>
                    <div class="contacts-value" style="color:#1a3a0f; font-size:15px; font-weight:500;">
                        <a href="mailto:info@naurzum.kz" style="color:#2d5a1b; text-decoration:none;">info@naurzum.kz</a>
                    </div>
                </div>
            </div>

        </div>

        {{-- ГРАФИК РАБОТЫ --}}
        <div class="contacts-card" style="background:#fff; border-radius:16px; padding:36px; border:1px solid #e8e0d0; margin-bottom:32px;">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:28px;">
                <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                <h3 class="contacts-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:20px; margin:0;">График работы</h3>
            </div>
            <div style="display:flex; flex-direction:column; gap:0;">
                <div class="schedule-row" style="display:flex; justify-content:space-between; padding:14px 0; border-bottom:1px solid #f0ead6;">
                    <span class="contacts-label" style="color:#666; font-size:14px;">Понедельник — Пятница</span>
                    <span class="contacts-value" style="color:#1a3a0f; font-size:14px; font-weight:600;">08:00 – 12:00 / 14:00 – 18:00</span>
                </div>
                <div class="schedule-row" style="display:flex; justify-content:space-between; padding:14px 0; border-bottom:1px solid #f0ead6;">
                    <span class="contacts-label" style="color:#666; font-size:14px;">Суббота</span>
                    <span class="contacts-value" style="color:#888; font-size:14px;">Выходной</span>
                </div>
                <div class="schedule-row" style="display:flex; justify-content:space-between; padding:14px 0;">
                    <span class="contacts-label" style="color:#666; font-size:14px;">Воскресенье</span>
                    <span class="contacts-value" style="color:#888; font-size:14px;">Выходной</span>
                </div>
            </div>
        </div>

        {{-- ТАБЛИЦА СОТРУДНИКОВ --}}
        <div class="contacts-card table-wrapper" style="background:#fff; border-radius:16px; overflow:hidden; border:1px solid #e8e0d0; margin-bottom:32px;">
            <div style="padding:28px 28px 0;">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h3 class="contacts-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:20px; margin:0;">
                        «НАУРЗУМ» МЕМЛЕКЕТТІК ТАБИҒИ ҚОРЫҒЫ — РММ
                    </h3>
                </div>
                <p style="color:#666; font-size:13px; margin-bottom:24px;">2025 жылғы IV тоқсанды қосы және жеке тұлғаларды қабылдау кестесі</p>
            </div>
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#1a3a0f;">
                            <th style="padding:12px 16px; text-align:left; font-size:12px; color:#a8d878; font-weight:500; white-space:nowrap;">Қабылдаушы тұлғалар</th>
                            <th style="padding:12px 16px; text-align:left; font-size:12px; color:#a8d878; font-weight:500; white-space:nowrap;">Қабылдаудың күндері мен уақыты</th>
                            <th style="padding:12px 16px; text-align:left; font-size:12px; color:#a8d878; font-weight:500; white-space:nowrap;">Қабылдау күндері</th>
                            <th style="padding:12px 16px; text-align:left; font-size:12px; color:#a8d878; font-weight:500; white-space:nowrap;">Қабылдау уақыты</th>
                            <th style="padding:12px 16px; text-align:left; font-size:12px; color:#a8d878; font-weight:500; white-space:nowrap;">Мекен-жайы</th>
                            <th style="padding:12px 16px; text-align:left; font-size:12px; color:#a8d878; font-weight:500; white-space:nowrap;">Байланыс телефоны</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom:1px solid #f0ead6;" onmouseover="this.style.background=''" onmouseout="this.style.background=''">
                            <td style="padding:14px 16px; font-size:13px; color:#1a3a0f; font-weight:500;">Қалиасбаев Дулат Тарихасович</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">Директор</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">Сейсенбі</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">15:00–17:00</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">Науырзым с. Қазбек би көшесі, 5</td>
                            <td style="padding:14px 16px; font-size:13px; color:#2d5a1b; font-weight:500;">8-714-54-21-5-41</td>
                        </tr>
                        <tr style="border-bottom:1px solid #f0ead6;" onmouseover="this.style.background=''" onmouseout="this.style.background=''">
                            <td style="padding:14px 16px; font-size:13px; color:#1a3a0f; font-weight:500;">Шандыбаев Нөрем-тауқович</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">Директор орынбасары</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">Сәрсенбі</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">15:00–17:00</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">Науырзым с. Қазбек би көшесі, 5</td>
                            <td style="padding:14px 16px; font-size:13px; color:#2d5a1b; font-weight:500;">8-714-54-21-5-41</td>
                        </tr>
                        <tr onmouseover="this.style.background=''" onmouseout="this.style.background=''">
                            <td style="padding:14px 16px; font-size:13px; color:#1a3a0f; font-weight:500;">Күрсебаев Слоным Қалиасович</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">Ғылыми қызмет меңгерді директордың орынбасары</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">Бейсенбі</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">15:00–17:00</td>
                            <td style="padding:14px 16px; font-size:13px; color:#555;">Науырзым с. Қазбек би көшесі, 5</td>
                            <td style="padding:14px 16px; font-size:13px; color:#2d5a1b; font-weight:500;">8-714-54-21-5-41</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- КАРТА --}}
        <div class="contacts-card" style="background:#fff; border-radius:16px; overflow:hidden; border:1px solid #e8e0d0;">
            <div style="padding:28px 28px 0;">
                <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
                    <div style="width:48px; height:3px; background:#1a3a0f; border-radius:2px;"></div>
                    <h3 class="contacts-title" style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:20px; margin:0;">Как нас найти</h3>
                </div>
            </div>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2697.0!2d64.5!3d51.2!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNTHCsDEyJzAwLjAiTiA2NMKwMzAnMDAuMCJF!5e0!3m2!1sru!2skz!4v1234567890"
                width="100%" height="360" style="border:0; display:block;" allowfullscreen loading="lazy">
            </iframe>
        </div>

    </div>
</div>

@endsection
