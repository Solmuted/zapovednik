<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::latest('published_at')->paginate(15);
        return view('admin.documents.index', compact('documents'));
    }

    public function create()
    {
        return view('admin.documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'file'         => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->only('title', 'published_at');

        if (empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('documents', 'public');
        }

        Document::create($data);

        return redirect()->route('admin.documents.index')
                         ->with('success', 'Документ добавлен!');
    }

    public function edit(Document $document)
    {
        return view('admin.documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'file'         => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'published_at' => 'nullable|date',
        ]);

        $data = $request->only('title', 'published_at');

        if ($request->hasFile('file')) {
            if ($document->file) {
                Storage::disk('public')->delete($document->file);
            }
            $data['file'] = $request->file('file')->store('documents', 'public');
        }

        $document->update($data);

        return redirect()->route('admin.documents.index')
                         ->with('success', 'Документ обновлён!');
    }

    public function destroy(Document $document)
    {
        if ($document->file) {
            Storage::disk('public')->delete($document->file);
        }
        $document->delete();

        return redirect()->route('admin.documents.index')
                         ->with('success', 'Документ удалён.');
    }
}
