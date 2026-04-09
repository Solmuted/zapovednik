@extends('layouts.admin')
@section('content')

<div class="mb-4">
    <a href="{{ route('admin.documents.index') }}"
       style="display:inline-flex; align-items:center; gap:6px; color:#a8d878; text-decoration:none; font-size:14px; border:1px solid #2d5a1b; padding:8px 16px; border-radius:8px; background:#152e0c; transition:all 0.2s;"
       onmouseover="this.style.background='#2d5a1b'" onmouseout="this.style.background='#152e0c'">
        ← Назад к списку
    </a>
</div>

<div style="background:#1e3a12; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.2); max-width:700px; border:1px solid #2d5a1b;">
    <h4 style="font-family:'Playfair Display',serif; color:#c8e89a; margin-bottom:28px; font-size:22px;">✏️ Редактировать документ</h4>

    @if($errors->any())
        <div style="background:#3a1212; color:#f87171; padding:12px 20px; border-radius:8px; margin-bottom:20px; border:1px solid #7f1d1d;">
            @foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
        </div>
    @endif

    <form action="{{ route('admin.documents.update', $document) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#a8d878; margin-bottom:6px;">Название *</label>
            <input type="text" name="title" value="{{ old('title', $document->title) }}"
                   style="width:100%; padding:12px 16px; border:1.5px solid #2d5a1b; border-radius:8px; font-size:14px; outline:none; background:#152e0c; color:#c8e89a;"
                   onfocus="this.style.borderColor='#a8d878'" onblur="this.style.borderColor='#2d5a1b'">
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#a8d878; margin-bottom:6px;">Файл</label>
            @if($document->file)
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:10px; padding:10px 14px; background:#152e0c; border-radius:8px; border:1px solid #2d5a1b;">
                    <span style="font-size:20px;">📄</span>
                    <a href="{{ Storage::url($document->file) }}" target="_blank"
                       style="color:#a8d878; font-size:13px; text-decoration:none;">Текущий файл — нажми для просмотра</a>
                </div>
            @endif
            <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                   style="width:100%; padding:10px; border:1.5px dashed #2d5a1b; border-radius:8px; font-size:14px; cursor:pointer; background:#152e0c; color:#a8d878;">
            <div style="font-size:11px; color:#4a7c2f; margin-top:4px;">Загрузите новый файл чтобы заменить текущий</div>
        </div>

        <div style="margin-bottom:28px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#a8d878; margin-bottom:6px;">📅 Дата публикации</label>
            <input type="datetime-local" name="published_at"
                   value="{{ old('published_at', $document->published_at?->format('Y-m-d\TH:i')) }}"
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

@endsection
