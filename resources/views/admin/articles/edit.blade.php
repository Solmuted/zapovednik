@extends('layouts.admin')
@section('content')

<div class="mb-4">
    <a href="{{ route('admin.articles.index') }}"
       style="display:inline-flex; align-items:center; gap:6px; color:#a8d878; text-decoration:none; font-size:14px; border:1px solid #2d5a1b; padding:8px 16px; border-radius:8px; background:#152e0c; transition:all 0.2s;"
       onmouseover="this.style.background='#2d5a1b'" onmouseout="this.style.background='#152e0c'">
        ← Назад к списку
    </a>
</div>

<div style="background:#1e3a12; border-radius:16px; padding:36px; max-width:800px; border:1px solid #2d5a1b;">
    <h4 style="font-family:'Playfair Display',serif; color:#c8e89a; margin-bottom:28px; font-size:22px;">✏️ Редактировать статью</h4>

    @if($errors->any())
        <div style="background:#3a1212; color:#f87171; padding:12px 20px; border-radius:8px; margin-bottom:20px; border:1px solid #7f1d1d;">
            @foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
        </div>
    @endif

    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#a8d878; margin-bottom:6px;">Заголовок *</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}"
                   style="width:100%; padding:12px 16px; border:1.5px solid #2d5a1b; border-radius:8px; font-size:14px; outline:none; background:#152e0c; color:#c8e89a;"
                   onfocus="this.style.borderColor='#a8d878'" onblur="this.style.borderColor='#2d5a1b'">
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#a8d878; margin-bottom:6px;">Содержание</label>
            <div style="background:#152e0c; border:1.5px solid #2d5a1b; border-bottom:none; border-radius:8px 8px 0 0; padding:8px 12px; display:flex; gap:6px;">
                <button type="button" onclick="fmt('bold')" style="background:#1a3a0f; color:#a8d878; border:1px solid #2d5a1b; border-radius:4px; padding:4px 10px; font-size:13px; cursor:pointer; font-weight:bold;" onmouseover="this.style.background='#2d5a1b'" onmouseout="this.style.background='#1a3a0f'">B</button>
                <button type="button" onclick="fmt('italic')" style="background:#1a3a0f; color:#a8d878; border:1px solid #2d5a1b; border-radius:4px; padding:4px 10px; font-size:13px; cursor:pointer; font-style:italic;" onmouseover="this.style.background='#2d5a1b'" onmouseout="this.style.background='#1a3a0f'">I</button>
                <button type="button" onclick="insertNewline()" style="background:#1a3a0f; color:#a8d878; border:1px solid #2d5a1b; border-radius:4px; padding:4px 10px; font-size:12px; cursor:pointer;" onmouseover="this.style.background='#2d5a1b'" onmouseout="this.style.background='#1a3a0f'">¶ Абзац</button>
            </div>
            <textarea id="content-editor" name="content" rows="16"
                      style="width:100%; padding:16px; border:1.5px solid #2d5a1b; border-radius:0 0 8px 8px; font-size:14px; outline:none; background:#152e0c; color:#c8e89a; resize:vertical; line-height:1.8; font-family:'Inter',sans-serif;"
                      onfocus="this.style.borderColor='#a8d878'" onblur="this.style.borderColor='#2d5a1b'">{{ old('content', $article->content) }}</textarea>
            <div style="text-align:right; font-size:11px; color:#4a7c2f; margin-top:4px;"><span id="char-count">0</span> символов</div>
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#a8d878; margin-bottom:6px;">Обложка</label>
            @if($article->image)
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:10px; padding:10px 14px; background:#152e0c; border-radius:8px; border:1px solid #2d5a1b;">
                    <img src="{{ Storage::url($article->image) }}" style="width:60px; height:60px; border-radius:8px; object-fit:cover;">
                    <span style="font-size:12px; color:#6a9a4a;">Текущая обложка. Загрузите новую чтобы заменить.</span>
                </div>
            @endif
            <input type="file" name="image" accept="image/*"
                   style="width:100%; padding:10px; border:1.5px dashed #2d5a1b; border-radius:8px; font-size:14px; cursor:pointer; background:#152e0c; color:#a8d878;">
        </div>

        <div style="margin-bottom:28px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#a8d878; margin-bottom:6px;">📅 Дата публикации</label>
            <input type="datetime-local" name="published_at"
                   value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
                   style="width:100%; padding:12px 16px; border:1.5px solid #2d5a1b; border-radius:8px; font-size:14px; outline:none; background:#152e0c; color:#c8e89a; cursor:pointer;"
                   onfocus="this.style.borderColor='#a8d878'" onblur="this.style.borderColor='#2d5a1b'">
        </div>

        <button type="submit"
                style="background:#2d5a1b; color:#fff; padding:14px 36px; border:none; border-radius:8px; font-size:15px; cursor:pointer; width:100%; transition:background 0.2s;"
                onmouseover="this.style.background='#4a7c2f'" onmouseout="this.style.background='#2d5a1b'">
            💾 Сохранить изменения
        </button>
    </form>
</div>

<script>
const editor = document.getElementById('content-editor');
editor.addEventListener('input', () => { document.getElementById('char-count').textContent = editor.value.length; });
document.getElementById('char-count').textContent = editor.value.length;
function fmt(type) {
    const s = editor.selectionStart, e = editor.selectionEnd;
    const sel = editor.value.substring(s, e);
    const wrapped = type === 'bold' ? `**${sel}**` : `_${sel}_`;
    editor.value = editor.value.substring(0, s) + wrapped + editor.value.substring(e);
    editor.focus();
}
function insertNewline() {
    const pos = editor.selectionStart;
    editor.value = editor.value.substring(0, pos) + '\n\n' + editor.value.substring(pos);
    editor.focus();
}
</script>

@endsection
