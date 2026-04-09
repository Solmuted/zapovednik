<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminNewsController extends Controller {

    public function index() {
        $news = News::latest()->paginate(15);
        return view('admin.news.index', compact('news'));
    }

    public function create() {
        return view('admin.news.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'content'       => 'required|string',
            'image'         => 'nullable|image|max:10240',
            'video_file'    => 'nullable|mimes:mp4,mov,avi,webm|max:102400',
            'published_at'  => 'nullable|date',
            'gallery'       => 'nullable|array',
            'gallery.*'     => 'nullable|image|max:10240',
            'files'         => 'nullable|array',
            'files.*'       => 'nullable|mimes:pdf,doc,docx|max:20480',
            'video_urls'    => 'nullable|array',
            'video_urls.*'  => 'nullable|url',
            'video_files'   => 'nullable|array',
            'video_files.*' => 'nullable|mimes:mp4,mov,avi,webm|max:102400',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }
        if ($request->hasFile('video_file')) {
            $data['video_file'] = $request->file('video_file')->store('news/videos', 'public');
        }
        if (empty($data['published_at'])) {
            $data['published_at'] = now()->toDateString();
        }

        $gallery = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                if ($file && $file->isValid()) {
                    $gallery[] = $file->store('news/gallery', 'public');
                }
            }
        }
        $data['gallery'] = !empty($gallery) ? $gallery : null;

        $files = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if ($file && $file->isValid()) {
                    $files[] = [
                        'path' => $file->store('news/files', 'public'),
                        'name' => $file->getClientOriginalName(),
                        'ext'  => $file->getClientOriginalExtension(),
                    ];
                }
            }
        }
        $data['files'] = !empty($files) ? $files : null;

        $videos = array_filter($request->input('video_urls', []), fn($v) => !empty($v));
        $data['videos'] = !empty($videos) ? array_values($videos) : null;
        unset($data['video_urls']);

        $videoFiles = [];
        if ($request->hasFile('video_files')) {
            foreach ($request->file('video_files') as $file) {
                if ($file && $file->isValid()) {
                    $videoFiles[] = [
                        'path' => $file->store('news/videos', 'public'),
                        'name' => $file->getClientOriginalName(),
                    ];
                }
            }
        }
        $data['video_files'] = !empty($videoFiles) ? $videoFiles : null;

        $news = News::create($data);

        if ($request->has('newsletter')) {
            $subscribers = \App\Models\User::where('newsletter', true)->get();
            foreach ($subscribers as $index => $user) {
                if ($index > 0) sleep(1);
                \Illuminate\Support\Facades\Mail::to($user->email)
                    ->send(new \App\Mail\NewsletterMail($news));
            }
        }

        return redirect()->route('admin.news.index')->with('success', 'Новость добавлена!');
    }

    public function edit(News $news) {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news) {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'content'       => 'required|string',
            'image'         => 'nullable|image|max:10240',
            'video_file'    => 'nullable|mimes:mp4,mov,avi,webm|max:102400',
            'published_at'  => 'nullable|date',
            'gallery'       => 'nullable|array',
            'gallery.*'     => 'nullable|image|max:10240',
            'files'         => 'nullable|array',
            'files.*'       => 'nullable|mimes:pdf,doc,docx|max:20480',
            'video_urls'    => 'nullable|array',
            'video_urls.*'  => 'nullable|url',
            'video_files'   => 'nullable|array',
            'video_files.*' => 'nullable|mimes:mp4,mov,avi,webm|max:102400',
        ]);

        if ($request->hasFile('image')) {
            if ($news->image) Storage::disk('public')->delete($news->image);
            $data['image'] = $request->file('image')->store('news', 'public');
        }
        if ($request->hasFile('video_file')) {
            if ($news->video_file) Storage::disk('public')->delete($news->video_file);
            $data['video_file'] = $request->file('video_file')->store('news/videos', 'public');
        }

        $existingGallery = $request->input('existing_gallery', []);
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                if ($file && $file->isValid()) {
                    $existingGallery[] = $file->store('news/gallery', 'public');
                }
            }
        }
        $oldGallery = $news->gallery ?? [];
        foreach ($oldGallery as $old) {
            if (!in_array($old, $existingGallery)) {
                Storage::disk('public')->delete($old);
            }
        }
        $data['gallery'] = !empty($existingGallery) ? $existingGallery : null;

        $existingFiles = [];
        if ($request->has('existing_files')) {
            foreach ($request->input('existing_files') as $f) {
                $existingFiles[] = json_decode($f, true);
            }
        }
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if ($file && $file->isValid()) {
                    $existingFiles[] = [
                        'path' => $file->store('news/files', 'public'),
                        'name' => $file->getClientOriginalName(),
                        'ext'  => $file->getClientOriginalExtension(),
                    ];
                }
            }
        }
        $oldFiles = $news->files ?? [];
        $existingPaths = array_column($existingFiles, 'path');
        foreach ($oldFiles as $old) {
            if (!in_array($old['path'], $existingPaths)) {
                Storage::disk('public')->delete($old['path']);
            }
        }
        $data['files'] = !empty($existingFiles) ? $existingFiles : null;

        $videos = array_filter($request->input('video_urls', []), fn($v) => !empty($v));
        $data['videos'] = !empty($videos) ? array_values($videos) : null;
        unset($data['video_urls']);

        // Существующие видео файлы
        $existingVideoFiles = [];
        if ($request->has('existing_video_files')) {
            foreach ($request->input('existing_video_files') as $f) {
                $existingVideoFiles[] = json_decode($f, true);
            }
        }
        if ($request->hasFile('video_files')) {
            foreach ($request->file('video_files') as $file) {
                if ($file && $file->isValid()) {
                    $existingVideoFiles[] = [
                        'path' => $file->store('news/videos', 'public'),
                        'name' => $file->getClientOriginalName(),
                    ];
                }
            }
        }
        $oldVideoFiles = $news->video_files ?? [];
        $existingVideoPaths = array_column($existingVideoFiles, 'path');
        foreach ($oldVideoFiles as $old) {
            if (!in_array($old['path'], $existingVideoPaths)) {
                Storage::disk('public')->delete($old['path']);
            }
        }
        $data['video_files'] = !empty($existingVideoFiles) ? $existingVideoFiles : null;

        $news->update($data);
        return redirect()->route('admin.news.index')->with('success', 'Обновлено!');
    }

    public function destroy(News $news) {
        if ($news->image) Storage::disk('public')->delete($news->image);
        if ($news->video_file) Storage::disk('public')->delete($news->video_file);
        if ($news->gallery) {
            foreach ($news->gallery as $photo) Storage::disk('public')->delete($photo);
        }
        if ($news->files) {
            foreach ($news->files as $file) Storage::disk('public')->delete($file['path']);
        }
        if ($news->video_files) {
            foreach ($news->video_files as $file) Storage::disk('public')->delete($file['path']);
        }
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Удалено!');
    }
}
