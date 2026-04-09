@extends('layouts.app')
@section('content')

<div style="background:#1a3a0f; padding:48px 0 32px; text-align:center;">
    <h1 style="font-family:'Playfair Display',serif; color:#fff; font-size:40px;">Животные заповедника</h1>
    <div style="width:60px; height:3px; background:#a8d878; margin:12px auto 24px;"></div>
    <div class="container">
        <div class="row justify-content-center g-3">
            <div class="col-md-5">
                <input type="text" id="search" placeholder="Поиск по названию..." class="form-control" style="border-radius:8px; border:none; font-size:14px;">
            </div>
            <div class="col-md-3">
                <select id="filter-status" class="form-control" style="border-radius:8px; border:none; font-size:14px;">
                    <option value="">Все статусы</option>
                    <option value="normal">Обычный</option>
                    <option value="rare">Редкий</option>
                    <option value="endangered">Исчезающий</option>
                    <option value="protected">Охраняемый</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div style="background:#f8f6f0; padding:48px 0;">
    <div class="container">
        <div id="no-results" style="display:none; text-align:center; padding:40px; color:#888;">
            Ничего не найдено
        </div>
        <div class="row g-4" id="animals-list">
            @forelse($animals as $animal)
            <div class="col-md-4 animal-item"
                data-name="{{ strtolower($animal->title) }}"
                data-status="{{ $animal->status }}">
                <div class="animal-card">
                    @if($animal->image)
                        <img src="{{ Storage::url($animal->image) }}" alt="{{ $animal->title }}">
                    @else
                        <div class="no-photo">Нет фото</div>
                    @endif
                    <div class="card-body">
                        <span style="display:inline-block; background:{{ $animal->status_color }}20; color:{{ $animal->status_color }}; border:1px solid {{ $animal->status_color }}; padding:2px 10px; border-radius:20px; font-size:11px; margin-bottom:8px;">
                            {{ $animal->status_label }}
                        </span>
                        <h5 class="card-title mb-2">{{ $animal->title }}</h5>
                        <p class="card-text mb-3">{{ Str::limit($animal->description, 100) }}</p>
                        <a href="/animals/{{ $animal->id }}" class="btn-green">Подробнее</a>
                    </div>
                </div>
            </div>
            @empty
                <p class="text-muted text-center w-100">Животные пока не добавлены</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $animals->links() }}</div>
    </div>
</div>

<script>
function filterAnimals() {
    const q = document.getElementById('search').value.toLowerCase();
    const status = document.getElementById('filter-status').value;
    let visible = 0;
    document.querySelectorAll('.animal-item').forEach(item => {
        const nameMatch = item.dataset.name.includes(q);
        const statusMatch = !status || item.dataset.status === status;
        const show = nameMatch && statusMatch;
        item.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('no-results').style.display = visible === 0 ? 'block' : 'none';
}
document.getElementById('search').addEventListener('input', filterAnimals);
document.getElementById('filter-status').addEventListener('change', filterAnimals);
</script>
@endsection