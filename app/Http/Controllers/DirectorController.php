<?php

namespace App\Http\Controllers;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DirectorController extends Controller
{
    public function index()
    {
        $documents = Document::query()
            ->with('unit')
            ->where('status', DocumentStatus::WAITING_DIRECTOR)
            ->orderBy('updated_at')
            ->get();

        return view('director.index', [
            'documents' => $documents,
            'statusLabels' => DocumentStatus::labels(),
        ]);
    }

    public function show(Document $document)
    {
        abort_if($document->status !== DocumentStatus::WAITING_DIRECTOR, 404);

        $document->load(['unit', 'logs.user']);

        $requiresSignature = !$document->requiresLegalSignature() || $document->isInternal();
        $recentLogs = $document->logs->sortByDesc('created_at')->take(5);

        return view('director.show', [
            'document' => $document,
            'requiresSignature' => $requiresSignature,
            'recentLogs' => $recentLogs,
        ]);
    }

    public function approve(Request $request, Document $document): RedirectResponse
    {
        abort_if($document->status !== DocumentStatus::WAITING_DIRECTOR, 403);

        $requiresSignature = !$document->requiresLegalSignature() || $document->isInternal();

        $data = $request->validate([
            'signature_data' => [$requiresSignature ? 'required' : 'nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($document->requiresLegalSignature()) {
            $document->legal_signature_path = null;
        }

        if ($requiresSignature && !empty($data['signature_data'])) {
            if ($document->director_signature_path) {
                Storage::disk('public')->delete($document->director_signature_path);
            }
            $document->director_signature_path = $this->storeSignatureData($data['signature_data'], 'director');
        } elseif (!$requiresSignature) {
            $document->director_signature_path = null;
        }

        if ($document->requiresQrCode()) {
            $meta = $this->buildSignatureMeta($document);
            $document->signature_meta = $meta;
            $document->qr_code_path = $this->generateQrCode($document, $meta);
        } else {
            $document->signature_meta = null;
            if ($document->qr_code_path) {
                Storage::disk('public')->delete($document->qr_code_path);
            }
            $document->qr_code_path = null;
        }

        $document->status = DocumentStatus::AWAITING_STAMP;
        $document->claimed_by_id = null;
        $document->approved_at = now();
        $document->feedback_notes = $data['notes'] ?? null;
        $document->save();

        $this->log($document, $request->user()->id, 'approved', 'Dokumen disetujui oleh direktur.');

        return redirect()->route('director.index')->with('success', 'Dokumen berhasil disetujui.');
    }

    public function requestRevision(Request $request, Document $document): RedirectResponse
    {
        abort_if($document->status !== DocumentStatus::WAITING_DIRECTOR, 403);

        $data = $request->validate([
            'notes' => ['required', 'string'],
            'feedback_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
        ]);

        if ($request->hasFile('feedback_file')) {
            if ($document->feedback_file_path) {
                Storage::disk('public')->delete($document->feedback_file_path);
            }
            $document->feedback_file_path = $request->file('feedback_file')->store('documents/feedback', 'public');
        }

        $document->update([
            'status' => DocumentStatus::REVISION,
            'claimed_by_id' => null,
            'feedback_notes' => $data['notes'],
            'returned_to_unit_at' => now(),
        ]);

        $this->log($document, $request->user()->id, 'revision', 'Direktur meminta revisi: ' . $data['notes']);

        return redirect()->route('director.index')->with('success', 'Permintaan revisi telah dikirim ke unit.');
    }

    public function reject(Request $request, Document $document): RedirectResponse
    {
        abort_if($document->status !== DocumentStatus::WAITING_DIRECTOR, 403);

        $data = $request->validate([
            'notes' => ['required', 'string'],
            'feedback_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
        ]);

        if ($request->hasFile('feedback_file')) {
            if ($document->feedback_file_path) {
                Storage::disk('public')->delete($document->feedback_file_path);
            }
            $document->feedback_file_path = $request->file('feedback_file')->store('documents/feedback', 'public');
        }

        $document->update([
            'status' => DocumentStatus::REJECTED,
            'claimed_by_id' => null,
            'feedback_notes' => $data['notes'],
            'rejected_at' => now(),
        ]);

        $this->log($document, $request->user()->id, 'rejected', 'Dokumen ditolak: ' . $data['notes']);

        return redirect()->route('director.index')->with('success', 'Dokumen telah ditolak.');
    }

    public function signatureInfo(Document $document)
    {
        abort_if(!$document->signature_meta, 404);

        return view('public.signature-info', [
            'document' => $document,
            'meta' => $document->signature_meta,
        ]);
    }

    protected function storeSignatureData(string $payload, string $prefix): string
    {
        if (!str_starts_with($payload, 'data:image')) {
            throw new \InvalidArgumentException('Format tanda tangan tidak valid.');
        }

        [$meta, $content] = explode(',', $payload);
        $extension = str_contains($meta, 'png') ? 'png' : 'jpg';
        $path = sprintf('signatures/%s/%s.%s', $prefix, uniqid(), $extension);
        Storage::disk('public')->put($path, base64_decode($content));

        return $path;
    }

    protected function buildSignatureMeta(Document $document): array
    {
        $signedAt = now();

        return [
            'signed_at' => $signedAt->format('d-m-Y H:i:s T'),
            'signed_by' => 'dr. William Tanoyo, M.Kes.',
            'purpose' => $document->purpose,
        ];
    }

    protected function generateQrCode(Document $document, array $meta): string
    {
        $url = route('signature.info', $document);
        $path = sprintf('signatures/qr/%s.png', uniqid());

        Storage::disk('public')->put($path, QrCode::format('png')->size(400)->generate($url));

        return $path;
    }

    protected function log(Document $document, ?int $userId, string $action, string $message): void
    {
        DocumentLog::create([
            'document_id' => $document->id,
            'user_id' => $userId,
            'action' => $action,
            'message' => $message,
        ]);
    }
}
