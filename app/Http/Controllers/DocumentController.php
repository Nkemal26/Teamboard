<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\User;
use App\Notifications\NewDocumentNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Document::with(['uploader', 'category']);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $documents = $query->latest()->paginate(10)->withQueryString();
        $categories = DocumentCategory::orderBy('name')->get();

        return view('documents.index', compact('documents', 'categories'));
    }

    public function create(): View
    {
        $categories = DocumentCategory::orderBy('name')->get();

        return view('documents.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:document_categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'document' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'max:10240'],
        ]);

        $file = $request->file('document');
        $path = $file->store('documents', 'local');

        $document = Document::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType() ?? 'application/octet-stream',
            'file_size' => $file->getSize(),
        ]);

        $document->load(['uploader', 'category']);

        $recipients = User::where('is_active', true)
            ->where('id', '!=', Auth::id())
            ->get();

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new NewDocumentNotification($document));
        }

        return redirect()->route('documents.index')->with('success', 'Document uploaded securely and team notified.');
    }

    public function download(Document $document): StreamedResponse
    {
        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Document file could not be found.');
        }

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(Document $document): RedirectResponse
    {
        if (! Auth::user()->isAdmin() && $document->user_id !== Auth::id()) {
            abort(403, 'You are not authorised to delete this document.');
        }

        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document deleted successfully.');
    }
}