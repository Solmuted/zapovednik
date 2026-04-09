@extends('layouts.admin')
@section('content')

<div style="display:flex; gap:12px; margin-bottom:24px; align-items:center;">
    <a href="{{ route('admin.veterans.index') }}"
       style="display:inline-flex; align-items:center; gap:6px; color:#a8d878; text-decoration:none; font-size:14px; border:1px solid #2d5a1b; padding:8px 16px; border-radius:8px; background:#152e0c; transition:all 0.2s;"
       onmouseover="this.style.background='#2d5a1b'" onmouseout="this.style.background='#152e0c'">← К списку</a>
    <a href="{{ route('admin.veterans.edit', $veteran) }}"
       style="display:inline-flex; align-items:center; gap:6px; color:#fff; text-decoration:none; font-size:14px; border:1px solid #4a7c2f; padding:8px 16px; border-radius:8px; background:#2d5a1b; transition:all 0.2s;"
       onmouseover="this.style.background='#4a7c2f'" onmouseout="this.style.background='#2d5a1b'">✏️ Редактировать</a>
    <a href="/veterans/{{ $veteran->id }}" target="_blank"
       style="display:inline-flex; align-items:center; gap:6px; color:#a8d878; text-decoration:none; font-size:14px; border:1px solid #2d5a1b; padding:8px 16px; border-radius:8px; background:#152e0c; transition:all 0.2s;"
       onmouseover="this.style.background='#1a3a0f'" onmouseout="this.style.background='#152e0c'">🌐 На сайте</a>
</div>

<div style="display:grid; grid-template-columns:320px 1fr; gap:24px; align-items:start;">

    {{-- ЛЕВАЯ КОЛОНКА --}}
    <div style="display:flex; flex-direction:column; gap:16px;">
        <div style="background:#1e3a12; border-radius:16px; overflow:hidden; border:1px solid #2d5a1b;">
            @if($veteran->image)
                <img src="{{ Storage::url($veteran->image) }}" alt="{{ $veteran->name }}"
                     style="width:100%; height:260px; object-fit:cover; object-position:top;">
            @else
                <div style="width:100%; height:200px; background:linear-gradient(135deg,#152e0c,#1a3a0f); display:flex; align-items:center; justify-content:center;">
                    <span style="font-size:72px;">🎖️</span>
                </div>
            @endif
            <div style="padding:20px;">
                <h4 style="font-family:'Playfair Display',serif; color:#c8e89a; font-size:18px; margin-bottom:16px;">{{ $veteran->name }}</h4>
                <div style="font-size:12px; color:#6a9a4a; margin-bottom:4px;">📅 {{ $veteran->published_at?->format('d.m.Y H:i') ?? $veteran->created_at->format('d.m.Y H:i') }}</div>
                <div style="font-size:12px; color:#6a9a4a;">📝 {{ mb_strlen($veteran->biography) }} символов</div>
            </div>
        </div>
    </div>

    {{-- ПРАВАЯ КОЛОНКА --}}
    <div style="display:flex; flex-direction:column; gap:20px;">

        {{-- Биография --}}
        <div style="background:#1e3a12; border-radius:16px; padding:28px; border:1px solid #2d5a1b;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
                <div style="width:36px; height:3px; background:#a8d878; border-radius:2px;"></div>
                <span style="font-size:11px; color:#6a9a4a; letter-spacing:3px; text-transform:uppercase;">Биография</span>
            </div>
            <div style="color:#c8e89a; font-size:14px; line-height:2; white-space:pre-line;">{{ $veteran->biography }}</div>
        </div>

        {{-- Галерея --}}
        <div style="background:#1e3a12; border-radius:16px; padding:28px; border:1px solid #2d5a1b;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
                <div style="width:36px; height:3px; background:#a8d878; border-radius:2px;"></div>
                <span style="font-size:11px; color:#6a9a4a; letter-spacing:3px; text-transform:uppercase;">Галерея фотографий</span>
            </div>

            {{-- Существующие фото --}}
            @if($veteran->photos->count() > 0)
            <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:12px; margin-bottom:24px;">
                @foreach($veteran->photos as $photo)
                <div style="position:relative; border-radius:10px; overflow:hidden; border:2px solid #2d5a1b;">
                    <img src="{{ Storage::url($photo->image) }}" alt=""
                         style="width:100%; height:140px; object-fit:cover; display:block; cursor:pointer;"
                         onclick="openLightbox('{{ Storage::url($photo->image) }}', '{{ $photo->caption }}')">
                    @if($photo->caption)
                        <div style="padding:6px 8px; background:#152e0c; font-size:11px; color:#8aaa6a;">{{ $photo->caption }}</div>
                    @endif
                    <form action="{{ route('admin.veterans.photos.delete', $photo) }}" method="POST"
                          onsubmit="return confirm('Удалить фото?')"
                          style="position:absolute; top:6px; right:6px;">
                        @csrf @method('DELETE')
                        <button type="submit"
                                style="background:rgba(58,18,18,0.9); color:#f87171; border:1px solid #7f1d1d; border-radius:6px; width:28px; height:28px; cursor:pointer; font-size:13px; display:flex; align-items:center; justify-content:center;">✕</button>
                    </form>
                </div>
                @endforeach
            </div>
            @else
                <div style="text-align:center; color:#4a7a2a; font-size:14px; padding:24px 0; margin-bottom:16px;">📷 Фотографий пока нет</div>
            @endif

            {{-- Загрузка новых фото --}}
        <form action="{{ route('admin.veterans.photos.add', $veteran) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:16px;">

                {{-- Слот 1 --}}
                <div style="background:#152e0c; border:1.5px dashed #2d5a1b; border-radius:10px; padding:16px; text-align:center;">
                    <div style="font-size:11px; color:#6a9a4a; margin-bottom:8px; letter-spacing:1px;">ФОТО 1</div>
                    <div id="preview1" style="width:100%; height:110px; background:#0f1f09; border-radius:8px; margin-bottom:8px; overflow:hidden; display:flex; align-items:center; justify-content:center;">
                        <span style="font-size:28px; color:#2d5a1b;">📷</span>
                    </div>
                    <input type="file" name="photos[]" accept="image/*"
                           onchange="previewImg(this, 'preview1')"
                           style="width:100%; font-size:11px; color:#a8d878; cursor:pointer;">
                </div>

                {{-- Слот 2 --}}
                <div style="background:#152e0c; border:1.5px dashed #2d5a1b; border-radius:10px; padding:16px; text-align:center;">
                    <div style="font-size:11px; color:#6a9a4a; margin-bottom:8px; letter-spacing:1px;">ФОТО 2</div>
                    <div id="preview2" style="width:100%; height:110px; background:#0f1f09; border-radius:8px; margin-bottom:8px; overflow:hidden; display:flex; align-items:center; justify-content:center;">
                        <span style="font-size:28px; color:#2d5a1b;">📷</span>
                    </div>
                    <input type="file" name="photos[]" accept="image/*"
                           onchange="previewImg(this, 'preview2')"
                           style="width:100%; font-size:11px; color:#a8d878; cursor:pointer;">
                </div>

                {{-- Слот 3 --}}
                <div style="background:#152e0c; border:1.5px dashed #2d5a1b; border-radius:10px; padding:16px; text-align:center;">
                    <div style="font-size:11px; color:#6a9a4a; margin-bottom:8px; letter-spacing:1px;">ФОТО 3</div>
                    <div id="preview3" style="width:100%; height:110px; background:#0f1f09; border-radius:8px; margin-bottom:8px; overflow:hidden; display:flex; align-items:center; justify-content:center;">
                        <span style="font-size:28px; color:#2d5a1b;">📷</span>
                    </div>
                    <input type="file" name="photos[]" accept="image/*"
                           onchange="previewImg(this, 'preview3')"
                           style="width:100%; font-size:11px; color:#a8d878; cursor:pointer;">
                </div>

            </div>

            {{-- Подпись --}}
            <div style="margin-bottom:12px;">
                <input type="text" name="caption" placeholder="Подпись к фото (необязательно)"
                       style="width:100%; padding:10px 14px; border:1.5px solid #2d5a1b; border-radius:8px; font-size:13px; background:#152e0c; color:#c8e89a; outline:none;"
                       onfocus="this.style.borderColor='#a8d878'" onblur="this.style.borderColor='#2d5a1b'">
            </div>

            <button type="submit"
                    style="background:#2d5a1b; color:#fff; padding:10px 24px; border:none; border-radius:8px; font-size:13px; cursor:pointer; width:100%; transition:background 0.2s;"
                    onmouseover="this.style.background='#4a7c2f'" onmouseout="this.style.background='#2d5a1b'">
                📤 Загрузить фотографии
            </button>
        </form>

        <script>
        function previewImg(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        </script>
        </div>

    </div>
</div>

{{-- LIGHTBOX --}}
<div id="lightbox" onclick="closeLightbox()"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.92); z-index:9999; align-items:center; justify-content:center; flex-direction:column; padding:20px;">
    <button onclick="event.stopPropagation(); closeLightbox()"
            style="position:fixed; top:20px; right:24px; background:none; border:none; color:#fff; font-size:36px; cursor:pointer; z-index:10000; line-height:1;">✕</button>
    <img id="lightbox-img" src="" alt=""
         style="max-width:90vw; max-height:85vh; object-fit:contain; border-radius:8px; box-shadow:0 8px 48px rgba(0,0,0,0.5);">
    <div id="lightbox-caption" style="color:rgba(255,255,255,0.7); font-size:14px; margin-top:16px; text-align:center;"></div>
</div>

<script>
function openLightbox(src, caption) {
    const lb = document.getElementById('lightbox');
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = caption || '';
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeLightbox();
});
</script>

@endsection
