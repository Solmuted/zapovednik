@extends('layouts.admin')
@section('page-title', 'Редактировать животное')
@section('content')
<div style="max-width:700px;">
    <a href="{{ route('admin.animals.index') }}" style="color:#2d5a1b; font-size:13px; text-decoration:none; display:inline-block; margin-bottom:20px;">← Назад</a>
    <div style="background:#fff; border-radius:12px; padding:32px; border:1px solid #e8ede8;">
        <form action="{{ route('admin.animals.update', $animal) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Название</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $animal->title) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" rows="5" class="form-control">{{ old('description', $animal->description) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Статус</label>
                <select name="status" class="form-control">
                    <option value="normal" {{ $animal->status == 'normal' ? 'selected' : '' }}>Обычный</option>
                    <option value="rare" {{ $animal->status == 'rare' ? 'selected' : '' }}>Редкий</option>
                    <option value="endangered" {{ $animal->status == 'endangered' ? 'selected' : '' }}>Исчезающий</option>
                    <option value="protected" {{ $animal->status == 'protected' ? 'selected' : '' }}>Охраняемый</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label">Фото</label>
                @if($animal->image)
                    <img src="{{ Storage::url($animal->image) }}" class="d-block mb-2 rounded" style="height:80px; object-fit:cover;">
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="d-flex gap-2">
                <button class="btn-primary-green">Обновить</button>
                <a href="{{ route('admin.animals.index') }}" style="padding:8px 20px; border:1px solid #dde8dd; border-radius:8px; font-size:13px; color:#666; text-decoration:none;">Отмена</a>
            </div>
        </form>
    </div>
</div>
@endsection