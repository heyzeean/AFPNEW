<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Store new uploaded document (MODAL FORM)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_number' => 'required|unique:documents,document_number',
            'title' => 'required|string|max:255',
            'receiving_unit' => 'required|string|max:255',
            'document_type' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $filePath = $request->file('file')->store('documents', 'public');

        Document::create([
            'document_number' => $validated['document_number'],
            'title' => $validated['title'],
            'sender_unit' => $validated['sender_unit'],
            'receiving_unit' => $validated['receiving_unit'],
            'document_type' => $validated['document_type'],
            'file_path' => $filePath,
            'status' => 'incoming',
        ]);

        return redirect()
            ->route('incoming.index')
            ->with('success', 'Document uploaded successfully.');
    }

    /**
     * Show document details
     */
    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    /**
     * Download document file
     */
    public function download(Document $document)
    {
        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('public')->download($document->file_path);
    }

public function index()
{
    $documents = Document::with(['receivingUnit'])->latest()->get();
    $units = Unit::orderBy('name')->get();

    return view('documents.index', compact('documents','units'));
}

    /**
     * Mark document as received
     */
    public function receive(Document $document)
    {
        if ($document->status !== 'incoming') {
            return back()->with('error', 'Document already processed.');
        }

        $document->update([
            'status' => 'received',
        ]);

        return redirect()
            ->route('incoming.index')
            ->with('success', 'Document marked as received.');
    }
}
