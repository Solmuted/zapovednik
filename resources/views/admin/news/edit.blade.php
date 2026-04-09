@extends('layouts.admin')
@section('page-title', 'Редактировать новость')
@section('content')
<div style="max-width:700px;">
    <a href="{{ route('admin.news.index') }}" style="color:#2d5a1b; font-size:13px; text-decoration:none; display:inline-block; margin-bottom:20px;">← Назад</a>
    <div style="background:#fff; border-radius:12px; padding:32px; border:1px solid #e8ede8;">
        <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Заголовок</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Содержание</label>
                <textarea name="content" rows="8" class="form-control">{{ old('content', $news->content) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Дата публикации</label>
                <input type="date" name="published_at" class="form-control"
                    value="{{ old('published_at', $news->published_at?->toDateString() ?? now()->toDateString()) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Главное фото</label>
                @if($news->image)
                    <img src="{{ Storage::url($news->image) }}" class="d-block mb-2 rounded" style="height:80px; object-fit:cover;">
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            {{-- Дополнительные фото --}}
            <div class="mb-4">
                <label class="form-label">Дополнительные фото <span style="color:#aaa; font-weight:400; font-size:12px;">(под текстом)</span></label>
                @if($news->gallery && count($news->gallery))
                    <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
                        @foreach($news->gallery as $index => $photo)
                            <div style="position:relative;" id="gallery-item-{{ $index }}">
                                <img src="{{ Storage::url($photo) }}" style="width:90px; height:90px; object-fit:cover; border-radius:8px; border:1px solid #e0e8e0;">
                                <button type="button" onclick="removeExistingPhoto({{ $index }})"
                                    style="position:absolute; top:-6px; right:-6px; width:20px; height:20px; background:#e53935; color:#fff; border:none; border-radius:50%; font-size:12px; cursor:pointer; line-height:1;">✕</button>
                                <input type="hidden" name="existing_gallery[]" value="{{ $photo }}" id="existing-input-{{ $index }}">
                            </div>
                        @endforeach
                    </div>
                @endif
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
                    @if($news->videos && count($news->videos))
                        @foreach($news->videos as $i => $url)
                            <div class="video-url-row d-flex align-items-center gap-2 mb-2">
                                <input type="url" name="video_urls[]" class="form-control" value="{{ $url }}" placeholder="https://www.youtube.com/watch?v=...">
                                <button type="button" onclick="this.parentElement.remove()"
                                    style="padding:6px 14px; background:#e53935; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">−</button>
                            </div>
                        @endforeach
                    @else
                        <div class="video-url-row d-flex align-items-center gap-2 mb-2">
                            <input type="url" name="video_urls[]" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                            <button type="button" onclick="addVideoRow()"
                                style="padding:6px 14px; background:#2d5a1b; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">+</button>
                        </div>
                    @endif
                </div>
                <button type="button" onclick="addVideoRow()"
                    style="margin-top:6px; padding:5px 14px; background:#2d5a1b; color:#fff; border:none; border-radius:8px; font-size:13px; cursor:pointer;">+ Добавить видео</button>
            </div>

            {{-- Видео файлы с компьютера --}}
            <div class="mb-4">
                <label class="form-label">Видео с компьютера <span style="color:#aaa; font-weight:400; font-size:12px;">(mp4, mov, avi, webm — до 100 МБ)</span></label>
                @if($news->video_files && count($news->video_files))
                    <div style="margin-bottom:10px;">
                        @foreach($news->video_files as $i => $vf)
                            <div id="vfile-item-{{ $i }}" style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                                <span style="font-size:18px;">🎬</span>
                                <span style="font-size:13px; color:#444;">{{ $vf['name'] }}</span>
                                <button type="button" onclick="removeExistingVideoFile({{ $i }})"
                                    style="background:#e53935; color:#fff; border:none; border-radius:50%; width:20px; height:20px; font-size:12px; cursor:pointer; line-height:1;">✕</button>
                                <input type="hidden" name="existing_video_files[]" value='{{ json_encode($vf) }}' id="existing-vfile-{{ $i }}">
                            </div>
                        @endforeach
                    </div>
                @endif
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
                @if($news->files && count($news->files))
                    <div style="margin-bottom:10px;">
                        @foreach($news->files as $i => $file)
                            <div id="file-item-{{ $i }}" style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                                <span style="font-size:18px;">{{ $file['ext'] === 'pdf' ? '📄' : '📝' }}</span>
                                <a href="{{ Storage::url($file['path']) }}" target="_blank" style="color:#2d5a1b; font-size:13px;">{{ $file['name'] }}</a>
                                <button type="button" onclick="removeExistingFile({{ $i }})"
                                    style="background:#e53935; color:#fff; border:none; border-radius:50%; width:20px; height:20px; font-size:12px; cursor:pointer; line-height:1;">✕</button>
                                <input type="hidden" name="existing_files[]" value='{{ json_encode($file) }}' id="existing-file-{{ $i }}">
                            </div>
                        @endforeach
                    </div>
                @endif
                <div id="files-list">
                    <div class="file-row d-flex align-items-center gap-2 mb-2">
                        <input type="file" name="files[]" class="form-control" accept=".pdf,.doc,.docx" style="flex:1;">
                        <button type="button" onclick="addFileRow()"
                            style="padding:6px 14px; background:#2d5a1b; color:#fff; border:none; border-radius:8px; font-size:18px; cursor:pointer; line-height:1;">+</button>
                    </div>
                </div>
                <div style="font-size:12px; color:#aaa; margin-top:4px;">Нажмите «+» чтобы добавить ещё файл</div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn-primary-green">Обновить</button>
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

function removeExistingPhoto(index) {
    document.getElementById('gallery-item-' + index).remove();
}

function addVideoRow() {
    const list = document.getElementById('video-urls-list');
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

function removeExistingFile(index) {
    document.getElementById('file-item-' + index).remove();
}

function removeExistingVideoFile(index) {
    document.getElementById('vfile-item-' + index).remove();
}
</script>
@endsection
