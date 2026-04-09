@extends('layouts.app')
@section('content')

<style>
.doc-row {
    background: #fff;
    border-radius: 12px;
    padding: 16px 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    transition: transform 0.2s, box-shadow 0.2s;
    text-decoration: none;
}
.doc-row:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
body.dark .doc-row {
    background: #1a2e0f !important;
}
body.dark .doc-title {
    color: #c8e89a !important;
}
body.dark .doc-date {
    color: #6a9a4a !important;
}
body.dark .doc-section {
    background: #0f1f09 !important;
}
</style>

<div class="doc-section" style="background:#f8f6f0; padding:64px 0 80px;">
    <div class="container" style="max-width:860px;">

        <div class="text-center mb-5">
            <p style="color:#4a7c2f; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Официальные материалы</p>
            <h2 class="section-title">Документы</h2>
            <div class="divider mx-auto"></div>
        </div>

        <div style="display:flex; flex-direction:column; gap:12px;">
            @forelse($documents as $doc)
            <a href="{{ $doc->file ? Storage::url($doc->file) : '#' }}"
               target="{{ $doc->file ? '_blank' : '_self' }}"
               class="doc-row">

                {{-- Иконка --}}
                <div style="width:48px; height:48px; border-radius:10px; background:#1a3a0f; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    @php
                        $ext = $doc->file ? pathinfo($doc->file, PATHINFO_EXTENSION) : 'doc';
                    @endphp
                    @if($ext === 'pdf')
                        <span style="font-size:20px;">📄</span>
                    @elseif(in_array($ext, ['xls','xlsx']))
                        <span style="font-size:20px;">📊</span>
                    @else
                        <span style="font-size:20px;">📝</span>
                    @endif
                </div>

                {{-- Название --}}
                <div style="flex:1;">
                    <div class="doc-title" style="font-size:15px; font-weight:500; color:#1a3a0f; margin-bottom:4px;">
                        {{ $doc->title }}
                    </div>
                    <div class="doc-date" style="font-size:12px; color:#888;">
                        {{ $doc->published_at?->translatedFormat('d F Y') ?? $doc->created_at->translatedFormat('d F Y') }}
                    </div>
                </div>

                {{-- Скачать --}}
                @if($doc->file)
                <div style="background:#eaf3de; color:#1a3a0f; padding:6px 14px; border-radius:6px; font-size:12px; white-space:nowrap;">
                    ⬇ Скачать
                </div>
                @endif

            </a>
            @empty
            <div style="text-align:center; color:#888; padding:48px;">Документы пока не добавлены</div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $documents->links('vendor.pagination.custom') }}
        </div>

    </div>
</div>

@endsection
