<?php

namespace App\Http\Controllers;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $available = Document::query()
            ->with('unit')
            ->where('status', DocumentStatus::SUBMITTED)
            ->whereNull('claimed_by_id')
            ->orderBy('created_at')
            ->get();

        $myDocuments = Document::query()
            ->with('unit')
            ->where('claimed_by_id', $user->id)
            ->whereIn('status', [DocumentStatus::CLAIMED_LEGAL, DocumentStatus::CLAIMED_SECRETARY])
            ->orderByDesc('updated_at')
            ->get();

        $awaitingStamp = collect();
        if ($user->role === 'legal') {
            $awaitingStamp = Document::query()
                ->with('unit')
                ->where('status', DocumentStatus::AWAITING_STAMP)
                ->orderByDesc('updated_at')
                ->get();
        }

        return view('review.index', [
            'available' => $available,
            'myDocuments' => $myDocuments,
            'awaitingStamp' => $awaitingStamp,
            'statusLabels' => DocumentStatus::labels(),
        ]);
    }

    public function claim(Request $request, Document $document): RedirectResponse
    {
        $user = $request->user();

        if ($document->status !== DocumentStatus::SUBMITTED || $document->claimed_by_id) {
            return back()->with('error', 'Dokumen sudah diproses oleh petugas lain.');
        }

        $document->claimed_by_id = $user->id;
        $document->status = $user->role === 'legal'
            ? DocumentStatus::CLAIMED_LEGAL
            : DocumentStatus::CLAIMED_SECRETARY;
        $document->save();

        $this->log($document, $user->id, 'claimed', sprintf('%s mengambil alih dokumen.', ucfirst($user->role)));

        return redirect()->route('review.show', $document)->with('success', 'Dokumen berhasil diambil.');
    }

    public function show(Request $request, Document $document)
    {
        $user = $request->user();

        if ($document->claimed_by_id && $document->claimed_by_id !== $user->id) {
            abort(403);
        }

        if ($document->status === DocumentStatus::SUBMITTED && !$document->claimed_by_id) {
            return redirect()->route('review.index')->with('error', 'Silakan ambil dokumen terlebih dahulu.');
        }

        if ($user->role === 'legal' && $document->status === DocumentStatus::AWAITING_STAMP) {
            // allowed
        } elseif (!in_array($document->status, [DocumentStatus::CLAIMED_LEGAL, DocumentStatus::CLAIMED_SECRETARY], true)) {
            abort(403);
        }

        return view('review.show', [
            'document' => $document->load(['logs.user', 'unit']),
            'statusLabels' => DocumentStatus::labels(),
        ]);
    }

    public function forward(Request $request, Document $document): RedirectResponse
    {
        $user = $request->user();

        if ($document->claimed_by_id !== $user->id) {
            abort(403);
        }

        $document->update([
            'status' => DocumentStatus::WAITING_DIRECTOR,
            'claimed_by_id' => null,
        ]);

        $this->log($document, $user->id, 'forwarded', sprintf('Dokumen diteruskan ke direktur oleh %s.', ucfirst($user->role)));

        return redirect()->route('review.index')->with('success', 'Dokumen berhasil diteruskan ke direktur.');
    }

    public function returnToUnit(Request $request, Document $document): RedirectResponse
    {
        $user = $request->user();

        if ($document->claimed_by_id !== $user->id) {
            abort(403);
        }

        $data = $request->validate([
            'notes' => ['nullable', 'string'],
        ]);

        $document->update([
            'status' => DocumentStatus::RETURNED,
            'claimed_by_id' => null,
            'feedback_notes' => $data['notes'] ?? null,
            'returned_to_unit_at' => now(),
        ]);

        $this->log($document, $user->id, 'returned', 'Dokumen dikembalikan ke unit dengan catatan: ' . ($data['notes'] ?? '-'));

        return redirect()->route('review.index')->with('success', 'Dokumen dikembalikan ke unit.');
    }

    public function updateStatus(Request $request, Document $document): RedirectResponse
    {
        $user = $request->user();

        if ($user->role !== 'secretary') {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', [DocumentStatus::COMPLETED, DocumentStatus::REJECTED, DocumentStatus::PENDING])],
            'notes' => ['nullable', 'string'],
        ]);

        $document->status = $data['status'];
        if ($data['status'] === DocumentStatus::COMPLETED) {
            $document->completed_at = now();
        }
        if ($data['status'] === DocumentStatus::REJECTED) {
            $document->rejected_at = now();
        }
        $document->save();

        $message = 'Status diubah oleh sekretaris menjadi ' . ($data['status']);
        if (!empty($data['notes'])) {
            $message .= ' - Catatan: ' . $data['notes'];
        }

        $this->log($document, $user->id, 'status_changed', $message);

        return back()->with('success', 'Status dokumen diperbarui.');
    }

    public function finalizeByLegal(Request $request, Document $document): RedirectResponse
    {
        $user = $request->user();

        if ($user->role !== 'legal' || $document->status !== DocumentStatus::AWAITING_STAMP) {
            abort(403);
        }

        $data = $request->validate([
            'needs_stamp' => ['required', 'boolean'],
            'notes' => ['nullable', 'string'],
            'legal_signature_data' => ['nullable', 'string'],
            'legal_signature_file' => ['nullable', 'file', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        if ($document->requiresLegalSignature()) {
            if (empty($data['legal_signature_data']) && !$request->hasFile('legal_signature_file')) {
                return back()->withErrors(['legal_signature_data' => 'Tanda tangan kepala legal wajib diisi.']);
            }

            if (!empty($data['legal_signature_data'])) {
                if ($document->legal_signature_path) {
                    Storage::disk('public')->delete($document->legal_signature_path);
                }
                $document->legal_signature_path = $this->storeSignatureData($data['legal_signature_data'], 'legal');
            } elseif ($request->hasFile('legal_signature_file')) {
                if ($document->legal_signature_path) {
                    Storage::disk('public')->delete($document->legal_signature_path);
                }
                $document->legal_signature_path = $request->file('legal_signature_file')->store('signatures/legal', 'public');
            }
        }

        $document->needs_stamp = (bool) $data['needs_stamp'];
        $document->status = DocumentStatus::COMPLETED;
        $document->completed_at = now();
        $document->feedback_notes = $data['notes'] ?? null;
        $document->claimed_by_id = null;
        $document->save();

        $this->log($document, $user->id, 'finalized', sprintf('Dokumen selesai diproses. Stempel: %s.', $document->needs_stamp ? 'Diperlukan' : 'Tidak diperlukan'));

        return redirect()->route('review.index')->with('success', 'Dokumen dikembalikan ke unit.');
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
