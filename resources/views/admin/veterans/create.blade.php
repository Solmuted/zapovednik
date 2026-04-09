@extends('layouts.admin')
@section('content')

<div class="mb-4">
    <a href="{{ route('admin.veterans.index') }}" style="color:#1a3a0f; text-decoration:none; font-size:14px;">← Назад к списку</a>
</div>

<div style="background:#fff; border-radius:16px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,0.07); max-width:700px;">
    <h4 style="font-family:'Playfair Display',serif; color:#1a3a0f; margin-bottom:28px;">Добавить ветерана</h4>

    @if($errors->any())
        <div style="background:#fdecea; color:#c0392b; padding:12px 20px; border-radius:8px; margin-bottom:20px;">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.veterans.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#1a3a0f; margin-bottom:6px;">Имя *</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Полное имя ветерана"
                   style="width:100%; padding:12px 16px; border:1.5px solid #ddd; border-radius:8px; font-size:14px; outline:none;"
                   onfocus="this.style.borderColor='#1a3a0f'" onblur="this.style.borderColor='#ddd'">
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#1a3a0f; margin-bottom:6px;">Биография *</label>
            <textarea name="biography" rows="6" placeholder="Текст биографии..."
                      style="width:100%; padding:12px 16px; border:1.5px solid #ddd; border-radius:8px; font-size:14px; outline:none; resize:vertical;"
                      onfocus="this.style.borderColor='#1a3a0f'" onblur="this.style.borderColor='#ddd'">{{ old('biography') }}</textarea>
        </div>

        <div style="margin-bottom:28px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#1a3a0f; margin-bottom:6px;">Фотография</label>
            <input type="file" name="image" accept="image/*"
                   style="width:100%; padding:10px; border:1.5px dashed #ccc; border-radius:8px; font-size:14px; cursor:pointer;">
            <div style="font-size:11px; color:#888; margin-top:4px;">JPG, PNG — не более 2MB</div>
        </div>
        <div style="margin-bottom:28px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#c8e89a; margin-bottom:6px;">
                📅 Дата и время публикации
            </label>
            <input type="datetime-local" name="published_at"
                   value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                   style="width:100%; padding:12px 16px; border:1.5px solid #2d5a1b; border-radius:8px; font-size:14px; outline:none; background:#152e0c; color:#c8e89a; cursor:pointer;"
                   onfocus="this.style.borderColor='#a8d878'"
                   onblur="this.style.borderColor='#2d5a1b'">
            <div style="font-size:11px; color:#6a9a4a; margin-top:4px;">По умолчанию — текущее время</div>
        </div>
        <button type="submit"
                style="background:#1a3a0f; color:#fff; padding:12px 36px; border:none; border-radius:8px; font-size:15px; cursor:pointer; width:100%;">
            Сохранить ветерана
        </button>
    </form>
</div>

@endsection
