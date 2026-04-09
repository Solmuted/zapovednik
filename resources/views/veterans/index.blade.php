@extends('layouts.app')
@section('content')

<style>
.veteran-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    height: 100%;
    transition: transform 0.2s, box-shadow 0.2s;
}
.veteran-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 32px rgba(0,0,0,0.13);
}

body.dark .veteran-card {
    background: #1a2e0f !important;
    box-shadow: 0 2px 16px rgba(0,0,0,0.3);
}
body.dark .veteran-card:hover {
    box-shadow: 0 8px 32px rgba(0,0,0,0.5);
}
body.dark .veteran-date {
    color: #6a9a4a !important;
}
body.dark .veteran-name {
    color: #c8e89a !important;
}
body.dark .veteran-text {
    color: #8aaa6a !important;
}
body.dark .veterans-section {
    background: #0f1f09 !important;
}
</style>

<div class="veterans-section" style="background:#f8f6f0; padding:80px 0;">
    <div class="container">

        <div class="text-center mb-5">
            <p style="color:#4a7c2f; font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Память и уважение</p>
            <h2 class="section-title">Наши ветераны</h2>
            <div class="divider mx-auto"></div>
        </div>

        <div class="row g-4">
            @foreach($veterans as $veteran)
            <div class="col-md-6 col-lg-4">
		    <a href="{{ route('veterans.show', $veteran) }}" style="text-decoration:none; display:block; height:100%;">
		        <div class="veteran-card">
		            @if($veteran->image)
		                <img src="{{ Storage::url($veteran->image) }}" alt="{{ $veteran->name }}"
		                     style="width:100%; height:200px; object-fit:cover;">
		            @else
		                <div style="width:100%; height:160px; background:#1a3a0f; display:flex; align-items:center; justify-content:center;">
		                    <span style="font-size:56px;">🎖️</span>
		                </div>
		            @endif
		            <div style="padding:24px;">
		                <div class="veteran-date" style="font-size:11px; color:#888; margin-bottom:6px;">
		                    {{ $veteran->published_at?->format('d.m.Y') ?? $veteran->created_at->format('d.m.Y') }}
		                </div>
		                <h5 class="veteran-name" style="font-family:'Playfair Display',serif; color:#1a3a0f; margin-bottom:12px; font-size:17px;">
		                    {{ $veteran->name }}
		                </h5>
		                <p class="veteran-text" style="color:#555; font-size:14px; line-height:1.75; margin:0;">
		                    {{ Str::limit($veteran->biography, 120) }}
		                </p>
		            </div>
		        </div>
		    </a>
		</div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $veterans->links('vendor.pagination.custom') }}
        </div>

    </div>
</div>

@endsection
