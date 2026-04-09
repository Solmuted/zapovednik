<?php
namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller {

    public function index() {
        $news = News::latest()->paginate(10);
        return view('news.index', compact('news'));
    }

    public function show(News $news) {
        $comments = $news->comments()->with('user')->get();
        return view('news.show', compact('news', 'comments'));
    }

    public function create() {
        return view('admin.news.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'content'       => 'required|string',
            'image'         => 'nullable|image',
            'video_youtube' => 'nullable|url',
            'video_file'    => 'nullable|mimes:mp4,mov,avi,webm|max:102400',
            'published_at'  => 'nullable|date',
            'gallery'       => 'nullable|array',
            'gallery.*'     => 'nullable|image|max:10240',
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

        $news = News::create($data);

        if ($request->newsletter) {
            // ваша логика рассылки
        }

        return redirect()->route('admin.news.index')->with('success', 'Новость добавлена');
    }

    public function edit(News $news) {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news) {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'content'       => 'required|string',
            'image'         => 'nullable|image',
            'video_youtube' => 'nullable|url',
            'video_file'    => 'nullable|mimes:mp4,mov,avi,webm|max:102400',
            'published_at'  => 'nullable|date',
            'gallery'       => 'nullable|array',
            'gallery.*'     => 'nullable|image|max:10240',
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

        $news->update($data);
        return redirect()->route('admin.news.index')->with('success', 'Новость обновлена');
    }

    public function destroy(News $news) {
        if ($news->image) Storage::disk('public')->delete($news->image);
        if ($news->video_file) Storage::disk('public')->delete($news->video_file);
        if ($news->gallery) {
            foreach ($news->gallery as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Новость удалена');
    }
}
