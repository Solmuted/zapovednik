<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminAnimalController extends Controller {
    public function index() {
        $animals = Animal::latest()->paginate(15);
        return view('admin.animals.index', compact('animals'));
    }

    public function create() {
        return view('admin.animals.create');
    }

    public function store(Request $request) {
    $data = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'image'       => 'nullable|image|max:2048',
        'status'      => 'nullable|string',
    ]);
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('animals', 'public');
    }
    Animal::create($data);
    return redirect()->route('admin.animals.index')->with('success', 'Животное добавлено!');
}
    public function edit(Animal $animal) {
        return view('admin.animals.edit', compact('animal'));
    }

    public function update(Request $request, Animal $animal) {
    $data = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'image'       => 'nullable|image|max:2048',
        'status'      => 'nullable|string',
    ]);
    if ($request->hasFile('image')) {
        if ($animal->image) Storage::disk('public')->delete($animal->image);
        $data['image'] = $request->file('image')->store('animals', 'public');
    }
    $animal->update($data);
    return redirect()->route('admin.animals.index')->with('success', 'Обновлено!');
}

    public function destroy(Animal $animal) {
        if ($animal->image) Storage::disk('public')->delete($animal->image);
        $animal->delete();
        return redirect()->route('admin.animals.index')->with('success', 'Удалено!');
    }
}