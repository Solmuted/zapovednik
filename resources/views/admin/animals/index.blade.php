@extends('layouts.admin')
@section('page-title', 'Животные')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div style="font-size:13px; color:#888;">Всего: {{ $animals->total() }}</div>
    </div>
    <a href="{{ route('admin.animals.create') }}" class="btn-primary-green">+ Добавить животное</a>
</div>

<div class="admin-table">
    <table class="table">
        <thead>
            <tr><th>Фото</th><th>Название</th><th>Статус</th><th>Дата</th><th>Действия</th></tr>
        </thead>
        <tbody>
            @forelse($animals as $animal)
            <tr>
                <td>
                    @if($animal->image)
                        <img src="{{ Storage::url($animal->image) }}" style="width:48px; height:48px; object-fit:cover; border-radius:8px;">
                    @else
                        <div style="width:48px; height:48px; background:#eaf3de; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#aaa; font-size:18px;">🐾</div>
                    @endif
                </td>
                <td style="font-weight:500;">{{ $animal->title }}</td>
                <td>
                    <span class="badge-status" style="background:{{ $animal->status_color }}20; color:{{ $animal->status_color }}; border:1px solid {{ $animal->status_color }};">
                        {{ $animal->status_label }}
                    </span>
                </td>
                <td style="color:#888;">{{ $animal->created_at->format('d.m.Y') }}</td>
                <td>
                    <a href="{{ route('admin.animals.edit', $animal) }}" class="btn-edit">Изменить</a>
                    <form action="{{ route('admin.animals.destroy', $animal) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn-delete" onclick="return confirm('Удалить?')">Удалить</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Нет животных</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $animals->links() }}</div>
@endsection