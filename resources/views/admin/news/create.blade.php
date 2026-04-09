@extends('layouts.admin')
@section('page-title', 'Добавить новость')
@section('content')
<div style="max-width:700px;">
    <a href="{{ route('admin.news.index') }}" style="color:#2d5a1b; font-size:13px; text-decoration:none; display:inline-block; margin-bottom:20px;">← Назад</a>
    <div style="background:#fff; border-radius:12px; padding:32px; border:1px solid #e8ede8;">
        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Заголовок</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}" placeholder="Заголовок новости">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Содержание</label>
                <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror"
                    placeholder="Текст новости...">{{ old('content') }}</textarea>
                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Дата публикации</label>
                <input type="date" name="published_at"
                    class="form-control @error('published_at') is-invalid @enderror"
                    value="{{ old('published_at', now()->toDateString()) }}">
                @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Главное фото</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            {{-- Дополнительные фото --}}
            <div class="mb-3">
                <label class="form-label">Дополнительные фото <span style="color:#aaa; font-weight:400; font-size:12px;">(под текстом)</span></label>
                <div id="new-photos-list">
                    <div class="new-photo-row d-flex align-items-center gap-2 mb-2">
                        <input type="file" name="gallery[]" class="form-control" accept="image/*" style="flex:1;">
                        <button type="button" onclick="addPhotoRow()"
                            style="padding:6px 14px; background:#2d5a1b; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">+</button>
                    </div>
                </div>
                <div style="font-size:12px; color:#aaa; margin-top:4px;">Нажмите «+» чтобы добавить ещё фото</div>
            </div>

            {{-- Видео ссылки --}}
            <div class="mb-3">
                <label class="form-label">Видео ссылки <span style="color:#aaa; font-weight:400; font-size:12px;">(YouTube, Vimeo и др.)</span></label>
                <div id="video-urls-list">
                    <div class="video-url-row d-flex align-items-center gap-2 mb-2">
                        <input type="url" name="video_urls[]" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                        <button type="button" onclick="addVideoRow()"
                            style="padding:6px 14px; background:#2d5a1b; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">+</button>
                    </div>
                </div>
                <div style="font-size:12px; color:#aaa; margin-top:4px;">Нажмите «+» для ещё одного видео</div>
            </div>

            {{-- Видео файлы с компьютера --}}
            <div class="mb-3">
                <label class="form-label">Видео с компьютера <span style="color:#aaa; font-weight:400; font-size:12px;">(mp4, mov, avi, webm — до 100 МБ)</span></label>
                <div id="video-files-list">
                    <div class="video-file-row d-flex align-items-center gap-2 mb-2">
                        <input type="file" name="video_files[]" class="form-control" accept="video/mp4,video/mov,video/avi,video/webm" style="flex:1;">
                        <button type="button" onclick="addVideoFileRow()"
                            style="padding:6px 14px; background:#2d5a1b; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">+</button>
                    </div>
                </div>
                <div style="font-size:12px; color:#aaa; margin-top:4px;">Нажмите «+» чтобы добавить ещё видео</div>
            </div>

            {{-- Файлы PDF/Word --}}
            <div class="mb-3">
                <label class="form-label">Прикреплённые файлы <span style="color:#aaa; font-weight:400; font-size:12px;">(PDF, DOC, DOCX)</span></label>
                <div id="files-list">
                    <div class="file-row d-flex align-items-center gap-2 mb-2">
                        <input type="file" name="files[]" class="form-control" accept=".pdf,.doc,.docx" style="flex:1;">
                        <button type="button" onclick="addFileRow()"
                            style="padding:6px 14px; background:#2d5a1b; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">+</button>
                    </div>
                </div>
                <div style="font-size:12px; color:#aaa; margin-top:4px;">Нажмите «+» чтобы добавить ещё файл</div>
            </div>

            <div class="mb-4 d-flex align-items-center gap-2">
                <input type="checkbox" name="newsletter" id="newsletter" value="1" style="accent-color:#2d5a1b;">
                <label for="newsletter" style="font-size:14px; color:#444; cursor:pointer;">Отправить рассылку подписчикам</label>
            </div>

            <div class="d-flex gap-2">
                <button class="btn-primary-green">Сохранить</button>
                <a href="{{ route('admin.news.index') }}" style="padding:8px 20px; border:1px solid #dde8dd; border-radius:8px; font-size:13px; color:#666; text-decoration:none;">Отмена</a>
            </div>
        </form>
    </div>
</div>

<script>
function addPhotoRow() {
    const list = document.getElementById('new-photos-list');
    const div = document.createElement('div');
    div.className = 'new-photo-row d-flex align-items-center gap-2 mb-2';
    div.innerHTML = `<input type="file" name="gallery[]" class="form-control" accept="image/*" style="flex:1;">
        <button type="button" onclick="this.parentElement.remove()" style="padding:6px 14px; background:#e53935; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">−</button>`;
    list.appendChild(div);
}

function addVideoRow() {
    const list = document.getElementById('video-urls-list');
    list.querySelectorAll('.video-url-row button').forEach(btn => {
        btn.textContent = '−'; btn.style.background = '#e53935';
        btn.setAttribute('onclick', 'this.parentElement.remove()');
    });
    const div = document.createElement('div');
    div.className = 'video-url-row d-flex align-items-center gap-2 mb-2';
    div.innerHTML = `<input type="url" name="video_urls[]" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
        <button type="button" onclick="this.parentElement.remove()" style="padding:6px 14px; background:#e53935; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">−</button>`;
    list.appendChild(div);
}

function addVideoFileRow() {
    const list = document.getElementById('video-files-list');
    list.querySelectorAll('.video-file-row button').forEach(btn => {
        btn.textContent = '−'; btn.style.background = '#e53935';
        btn.setAttribute('onclick', 'this.parentElement.remove()');
    });
    const div = document.createElement('div');
    div.className = 'video-file-row d-flex align-items-center gap-2 mb-2';
    div.innerHTML = `<input type="file" name="video_files[]" class="form-control" accept="video/mp4,video/mov,video/avi,video/webm" style="flex:1;">
        <button type="button" onclick="this.parentElement.remove()" style="padding:6px 14px; background:#e53935; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">−</button>`;
    list.appendChild(div);
}

function addFileRow() {
    const list = document.getElementById('files-list');
    const div = document.createElement('div');
    div.className = 'file-row d-flex align-items-center gap-2 mb-2';
    div.innerHTML = `<input type="file" name="files[]" class="form-control" accept=".pdf,.doc,.docx" style="flex:1;">
        <button type="button" onclick="this.parentElement.remove()" style="padding:6px 14px; background:#e53935; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">−</button>`;
    list.appendChild(div);
}
</script>
@endsection
