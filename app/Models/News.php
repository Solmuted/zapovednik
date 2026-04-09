<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model {
    protected $fillable = [
        'title',
        'content',
        'image',
        'gallery',
        'video_youtube',
        'video_file',
        'published_at',
        'files',        // ← добавили
        'videos', // в $fillable
        'video_files',        // в $fillable
    ];

    protected $casts = [
        'published_at' => 'date',
        'gallery'      => 'array',
        'files'        => 'array', // ← добавили
        'videos' => 'array', // в $casts
        'video_files' => 'array', // в $casts
    ];

    public function comments() {
        return $this->hasMany(\App\Models\Comment::class)->latest();
    }
}
