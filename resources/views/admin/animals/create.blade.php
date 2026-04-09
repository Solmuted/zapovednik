@extends('layouts.admin')
@section('page-title', 'Добавить животное')
@section('content')
<div style="max-width:700px;">
    <a href="{{ route('admin.animals.index') }}" style="color:#2d5a1b; font-size:13px; text-decoration:none; display:inline-block; margin-bottom:20px;">← Назад</a>
    <div style="background:#fff; border-radius:12px; padding:32px; border:1px solid #e8ede8;">
        <form action="{{ route('admin.animals.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Название</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Например: Бурый медведь">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Описание животного...">{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Статус</label>
                <select name="status" class="form-control">
                    <option value="normal">Обычный</option>
                    <option value="rare">Редкий</option>
                    <option value="endangered">Исчезающий</option>
                    <option value="protected">Охраняемый</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label">Фото</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="d-flex gap-2">
                <button class="btn-primary-green">Сохранить</button>
                <a href="{{ route('admin.animals.index') }}" style="padding:8px 20px; border:1px solid #dde8dd; border-radius:8px; font-size:13px; color:#666; text-decoration:none;">Отмена</a>
            </div>
        </form>
    </div>
</div>
@endsection