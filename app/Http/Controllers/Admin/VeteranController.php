<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Veteran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\VeteranPhoto;

class VeteranController extends Controller
{



public function addPhoto(Request $request, Veteran $veteran)
{
    $request->validate([
        'photos.*' => 'required|image|max:2048',
        'caption'  => 'nullable|string|max:255',
    ]);

    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photo) {
            $path = $photo->store('veterans/photos', 'public');
            VeteranPhoto::create([
                'veteran_id' => $veteran->id,
                'image'      => $path,
                'caption'    => $request->caption,
            ]);
        }
    }

    return back()->with('success', 'Фотографии добавлены!');
}

public function deletePhoto(VeteranPhoto $photo)
{
    Storage::disk('public')->delete($photo->image);
    $photo->delete();
    return back()->with('success', 'Фото удалено.');
}
    
    public function index()
    {
        $veterans = Veteran::latest()->paginate(10);
        return view('admin.veterans.index', compact('veterans'));
    }

    public function create()
    {
        return view('admin.veterans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'biography'    => 'required|string',
            'image'        => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->only('name', 'biography', 'published_at');

        // Если дата не указана — ставим текущее время
        if (empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('veterans', 'public');
        }

        Veteran::create($data);

        return redirect()->route('admin.veterans.index')
                         ->with('success', 'Ветеран успешно добавлен!');
    }

    public function edit(Veteran $veteran)
    {
        return view('admin.veterans.edit', compact('veteran'));
    }

    public function update(Request $request, Veteran $veteran)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'biography'    => 'required|string',
            'image'        => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->only('name', 'biography', 'published_at');

        if ($request->hasFile('image')) {
            if ($veteran->image) {
                Storage::disk('public')->delete($veteran->image);
            }
            $data['image'] = $request->file('image')->store('veterans', 'public');
        }

        $veteran->update($data);

        return redirect()->route('admin.veterans.index')
                         ->with('success', 'Ветеран успешно обновлён!');
    }

    public function destroy(Veteran $veteran)
    {
        if ($veteran->image) {
            Storage::disk('public')->delete($veteran->image);
        }
        $veteran->delete();

        return redirect()->route('admin.veterans.index')
                         ->with('success', 'Ветеран удалён.');
    }

    public function show(Veteran $veteran)
    {
        return view('admin.veterans.show', compact('veteran'));
    }
}
