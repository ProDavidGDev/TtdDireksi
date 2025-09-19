<?php

namespace App\Http\Controllers;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = $request->user()->documents()->latest()->paginate(10);

        return view('documents.index', [
            'documents' => $documents,
            'statusLabels' => DocumentStatus::labels(),
        ]);
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateDocument($request);

        $path = null;
        if ($validated['submission_type'] === 'file' && $request->hasFile('document_file')) {
            $path = $request->file('document_file')->store('documents', 'public');
        }

        $document = Document::create([
            'unit_id' => $request->user()->id,
            'title' => $validated['title'],
            'purpose' => $validated['purpose'],
            'purpose_description' => $validated['purpose_description'] ?? null,
            'document_type' => $validated['document_type'],
            'page_count' => $validated['page_count'],
            'sk_date' => $validated['sk_date'] ?? null,
            'submission_type' => $validated['submission_type'],
            'document_file_path' => $path,
            'document_link' => $validated['document_link'] ?? null,
            'status' => DocumentStatus::SUBMITTED,
        ]);

        $this->log($document, $request->user()->id, 'created', 'Dokumen diajukan oleh unit.');

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil diajukan.');
    }

    public function show(Request $request, Document $document)
    {
        $this->authorizeDocument($request->user()->id, $document);

        return view('documents.show', [
            'document' => $document->load(['logs.user']),
            'statusLabels' => DocumentStatus::labels(),
        ]);
    }

    public function edit(Request $request, Document $document)
    {
        $this->authorizeDocument($request->user()->id, $document);

        return view('documents.edit', [
            'document' => $document,
        ]);
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $this->authorizeDocument($request->user()->id, $document);

        if (!in_array($document->status, [DocumentStatus::SUBMITTED, DocumentStatus::REVISION, DocumentStatus::RETURNED], true)) {
            abort(403, 'Dokumen tidak dapat diperbarui pada status saat ini.');
        }

        $validated = $this->validateDocument($request, $document);

        if ($validated['submission_type'] === 'file' && $request->hasFile('document_file')) {
            if ($document->document_file_path) {
                Storage::disk('public')->delete($document->document_file_path);
            }
            $document->document_file_path = $request->file('document_file')->store('documents', 'public');
            $document->document_link = null;
        }

        if ($validated['submission_type'] === 'link') {
            if ($document->document_file_path) {
                Storage::disk('public')->delete($document->document_file_path);
            }
            $document->document_file_path = null;
            $document->document_link = $validated['document_link'];
        }

        $document->fill([
            'title' => $validated['title'],
            'purpose' => $validated['purpose'],
            'purpose_description' => $validated['purpose_description'] ?? null,
            'document_type' => $validated['document_type'],
            'page_count' => $validated['page_count'],
            'sk_date' => $validated['sk_date'] ?? null,
            'submission_type' => $validated['submission_type'],
            'status' => DocumentStatus::SUBMITTED,
            'claimed_by_id' => null,
            'feedback_notes' => null,
            'feedback_file_path' => null,
            'returned_to_unit_at' => null,
        ])->save();

        $this->log($document, $request->user()->id, 'updated', 'Dokumen diperbarui oleh unit.');

        return redirect()->route('documents.show', $document)->with('success', 'Dokumen berhasil diperbarui dan diajukan kembali.');
    }

    public function logs(Request $request)
    {
        $documents = $request->user()->documents()
            ->whereIn('status', [
                DocumentStatus::COMPLETED,
                DocumentStatus::REJECTED,
                DocumentStatus::PENDING,
                DocumentStatus::RETURNED,
            ])->with('logs.user')->latest()->paginate(10);

        return view('documents.logs', [
            'documents' => $documents,
            'statusLabels' => DocumentStatus::labels(),
        ]);
    }

    protected function authorizeDocument(int $userId, Document $document): void
    {
        if ($document->unit_id !== $userId) {
            abort(403);
        }
    }

    protected function validateDocument(Request $request, ?Document $document = null): array
    {
        $submissionRule = $document?->submission_type ?? $request->input('submission_type');

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'purpose' => ['required', 'string', 'max:255'],
            'purpose_description' => ['nullable', 'string'],
            'document_type' => ['required', 'in:internal,eksternal'],
            'page_count' => ['required', 'integer', 'min:1'],
            'sk_date' => ['nullable', 'date'],
            'submission_type' => ['required', 'in:file,link'],
            'document_file' => [
                $submissionRule === 'file' ? 'required' : 'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx',
                'max:20480',
            ],
            'document_link' => [
                $submissionRule === 'link' ? 'required' : 'nullable',
                'url',
            ],
        ]);
    }

    protected function log(Document $document, int $userId, string $action, string $message): void
    {
        DocumentLog::create([
            'document_id' => $document->id,
            'user_id' => $userId,
            'action' => $action,
            'message' => $message,
        ]);
    }
}
