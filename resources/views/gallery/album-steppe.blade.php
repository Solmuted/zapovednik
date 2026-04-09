@extends('layouts.app')
@section('content')
<style>
.gallery-section { background: #f8f6f0; }
body.dark .gallery-section { background: #0f1f09 !important; }
body.dark .photo-caption { color: #8aaa6a !important; }
body.dark .photo-thumb { border-color: #2d5a1b !important; }
</style>

<div style="position:relative; height:300px; overflow:hidden; margin-top:-72px;">
    <img src="/images/step_00002.jpg" alt=""
         style="width:100%; height:100%; object-fit:cover; object-position:center;"
         onerror="this.src='/images/slide_00005.jpg'">
    <div style="position:absolute; inset:0; background:linear-gradient(to bottom, rgba(10,30,5,0.3), rgba(10,30,5,0.85));"></div>
    <div style="position:absolute; inset:0; display:flex; align-items:flex-end; padding:48px;">
        <div>
            <a href="/gallery" style="color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px;">← Галерея</a>
            <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:36px; margin:12px 0 8px; line-height:1.3;">🌾 Степная экосистема</h1>
            <div style="color:rgba(255,255,255,0.7); font-size:13px;">📷 Фото · 14 декабря 2016 · 28 фотографий</div>
        </div>
    </div>
</div>

<div class="gallery-section" style="padding:48px 0 80px;">
    <div class="container" style="max-width:1000px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px,1fr)); gap:16px;">
            @foreach([
                ['step_00008.jpg',       ''],
                ['step_00022.jpg',       'Степной лунь'],
                ['step_00021.jpg',       'Прострел желтоватый'],
                ['step_00020.jpg',       ''],
                ['step_00019.jpg',       'Журавль-красавка'],
                ['step_00018.jpg',       'Жёлтый суслик'],
                ['step_00017.jpg',       ''],
                ['step_00016.jpg',       ''],
                ['step_00015.jpg',       ''],
                ['step_00014.jpg',       ''],
                ['step_00013.jpg',       ''],
                ['step_00012.jpg',       ''],
                ['step_00011.jpg',       ''],
                ['step_00010.jpg',       ''],
                ['step_00009.jpg',       ''],
                ['step_00007_thumb.jpg', ''],
                ['step_00006.jpg',       ''],
                ['step_00005.jpg',       ''],
                ['step_00004.jpg',       ''],
                ['step_00003.jpg',       ''],
                ['step_00002.jpg',       'Степная экосистема'],
                ['step_00001.jpg',       ''],
                ['step_00051.jpg',       ''],
                ['step_00052.jpg',       ''],
                ['step_00053.jpg',       ''],
                ['step_00054.jpg',       ''],
                ['step_00055.jpg',       ''],
            ] as $idx => [$file, $caption])
            <div class="photo-thumb" style="border-radius:12px; overflow:hidden; border:2px solid #e8e0d0; cursor:pointer; background:#f0f0f0;"
                 onclick="openGallery({{ $idx }})">
                <div style="aspect-ratio:4/3; overflow:hidden;">
                    <img src="/images/{{ $file }}" alt="{{ $caption ?: 'Фото ' . ($idx + 1) }}"
                         style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                         onmouseover="this.style.transform='scale(1.05)'"
                         onmouseout="this.style.transform='scale(1)'"
                         onerror="this.parentElement.parentElement.style.background='#1a3a0f'; this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;font-size:32px;\'>🌾</div>'">
                </div>
                @if($caption)
                <div class="photo-caption" style="padding:10px 12px; font-size:12px; color:#666;">{{ $caption }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- LIGHTBOX --}}
<div id="gallery-lb" onclick="closeGallery()"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.95); z-index:9999; align-items:center; justify-content:center; flex-direction:column;">
    <button onclick="event.stopPropagation(); closeGallery()"
            style="position:fixed; top:20px; right:24px; background:rgba(255,255,255,0.15); border:none; color:#fff; font-size:22px; cursor:pointer; width:44px; height:44px; border-radius:50%; z-index:10000;">✕</button>
    <div id="lb-counter" style="position:fixed; top:26px; left:50%; transform:translateX(-50%); color:rgba(255,255,255,0.6); font-size:14px; z-index:10000;"></div>
    <div id="lb-caption" style="position:fixed; bottom:24px; left:50%; transform:translateX(-50%); color:rgba(255,255,255,0.8); font-size:14px; z-index:10000;"></div>
    <button onclick="event.stopPropagation(); changeGallery(-1)"
            style="position:fixed; left:16px; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.15); border:none; color:#fff; font-size:32px; cursor:pointer; width:52px; height:52px; border-radius:50%; z-index:10000;">‹</button>
    <img id="gallery-img" src="" onclick="event.stopPropagation()"
         style="max-width:88vw; max-height:85vh; object-fit:contain; border-radius:8px; transition:opacity 0.2s;">
    <button onclick="event.stopPropagation(); changeGallery(1)"
            style="position:fixed; right:16px; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.15); border:none; color:#fff; font-size:32px; cursor:pointer; width:52px; height:52px; border-radius:50%; z-index:10000;">›</button>
</div>

<script>
const galleryPhotos = [
    { src: '/images/step_00008.jpg',       cap: '' },
    { src: '/images/step_00022.jpg',       cap: 'Степной лунь' },
    { src: '/images/step_00021.jpg',       cap: 'Прострел желтоватый' },
    { src: '/images/step_00020.jpg',       cap: '' },
    { src: '/images/step_00019.jpg',       cap: 'Журавль-красавка' },
    { src: '/images/step_00018.jpg',       cap: 'Жёлтый суслик' },
    { src: '/images/step_00017.jpg',       cap: '' },
    { src: '/images/step_00016.jpg',       cap: '' },
    { src: '/images/step_00015.jpg',       cap: '' },
    { src: '/images/step_00014.jpg',       cap: '' },
    { src: '/images/step_00013.jpg',       cap: '' },
    { src: '/images/step_00012.jpg',       cap: '' },
    { src: '/images/step_00011.jpg',       cap: '' },
    { src: '/images/step_00010.jpg',       cap: '' },
    { src: '/images/step_00009.jpg',       cap: '' },
    { src: '/images/step_00007_thumb.jpg', cap: '' },
    { src: '/images/step_00006.jpg',       cap: '' },
    { src: '/images/step_00005.jpg',       cap: '' },
    { src: '/images/step_00004.jpg',       cap: '' },
    { src: '/images/step_00003.jpg',       cap: '' },
    { src: '/images/step_00002.jpg',       cap: 'Степная экосистема' },
    { src: '/images/step_00001.jpg',       cap: '' },
    { src: '/images/step_00051.jpg',       cap: '' },
    { src: '/images/step_00052.jpg',       cap: '' },
    { src: '/images/step_00053.jpg',       cap: '' },
    { src: '/images/step_00054.jpg',       cap: '' },
    { src: '/images/step_00055.jpg',       cap: '' },
];
let galIdx = 0;
function openGallery(i) { galIdx = i; document.getElementById('gallery-lb').style.display = 'flex'; document.body.style.overflow = 'hidden'; updateGallery(); }
function closeGallery() { document.getElementById('gallery-lb').style.display = 'none'; document.body.style.overflow = ''; }
function changeGallery(dir) { galIdx = (galIdx + dir + galleryPhotos.length) % galleryPhotos.length; updateGallery(); }
function updateGallery() {
    const img = document.getElementById('gallery-img');
    img.style.opacity = '0';
    setTimeout(() => { img.src = galleryPhotos[galIdx].src; img.style.opacity = '1'; }, 150);
    document.getElementById('lb-counter').textContent = (galIdx + 1) + ' / ' + galleryPhotos.length;
    document.getElementById('lb-caption').textContent = galleryPhotos[galIdx].cap;
}
document.addEventListener('keydown', e => {
    if (document.getElementById('gallery-lb').style.display === 'flex') {
        if (e.key === 'Escape') closeGallery();
        if (e.key === 'ArrowRight') changeGallery(1);
        if (e.key === 'ArrowLeft') changeGallery(-1);
    }
});
</script>
@endsection
