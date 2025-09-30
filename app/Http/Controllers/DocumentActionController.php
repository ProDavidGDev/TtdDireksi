<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Http\Requests\ReviseRequest;
use App\Http\Requests\RejectRequest;

class DocumentActionController extends Controller
{
    public function signForm(Document $document)
    {
        $this->authorize('approve', $document);

        if (is_null($document->fwd_to_director_at)) abort(403);

        $palette = config('signatures.director', []);

        return view('documents.sign', [
            'document' => $document,
            'palette'  => $palette,
        ]);
    }

    public function signStore(Request $r, Document $document)
    {
        $this->authorize('approve', $document);

        if (is_null($document->fwd_to_director_at)) abort(403);

        $r->validate([
            'signature_color' => 'required|string',
        ]);

        $palette = config('signatures.director', []);
        $color   = strtolower($r->input('signature_color'));

        if (!array_key_exists($color, $palette)) {
            return back()->with('err', 'Warna tanda tangan tidak tersedia.');
        }

        $preset   = $palette[$color];
        $filename = $preset['filename'] ?? 'signature-'.$color.'.png';
        $encoded  = $preset['data'] ?? null;

        if (empty($encoded)) {
            return back()->with('err', 'Data tanda tangan preset tidak ditemukan di konfigurasi.');
        }

        $binary = base64_decode($encoded, true);

        if ($binary === false) {
            return back()->with('err', 'Gagal memuat tanda tangan preset.');
        }

        $targetDir  = 'signatures';
        $extension  = pathinfo($filename, PATHINFO_EXTENSION) ?: 'png';
        $targetName = 'doc_'.$document->id.'_'. $color .'.'.$extension;
        Storage::disk('public')->put($targetDir.'/'.$targetName, $binary);

        $document->forceFill([
            'director_signature_path' => $targetDir.'/'.$targetName,
            'signature_color'         => $color,
        ])->save();

        return back()->with('ok', 'Tanda tangan warna '.strtoupper($color).' siap digunakan.');
    }

    public function generateQr(Request $r, Document $document)
    {
        $this->authorize('approve', $document);

        if (is_null($document->fwd_to_director_at)) abort(403);

        if (!$document->requiresQr()) {
            return back()->with('err', 'Dokumen ini tidak memerlukan QR code.');
        }

        $token = Str::uuid()->toString();
        $url   = route('signatures.proof', $token);

        $document->forceFill([
            'qr_token' => $token,
            'qr_url'   => $url,
        ])->save();

        return back()->with('ok', 'QR code diperbarui dan siap dibagikan.');
    }

    // APPROVE (hanya direktur)
public function approve(Request $r, Document $document)
    {
        $this->authorize('approve', $document);

        $document->update([
            'status'      => Document::ST_ACCEPTED,
            'keterangan'  => null,
            'approved_at' => now(),
            'approved_by' => $r->user()->id,
        ]);

        if ($document->requiresQr() && empty($document->qr_token)) {
            $token = Str::uuid()->toString();
            $document->forceFill([
                'qr_token' => $token,
                'qr_url'   => route('signatures.proof', $token),
            ])->save();
        }

        return back()->with('ok', 'Dokumen di-approve.');
    }

// REVISI
public function revise(\App\Http\Requests\ReviseRequest $r, \App\Models\Document $document)
{
    $this->authorize('revise', $document);

    $document->update([
        'status'                  => \App\Models\Document::ST_REVISI,
        'keterangan'              => $r->keterangan,
        'approved_at'             => null,
        'approved_by'             => null,
        'director_signature_path' => null,
        'fwd_to_director_at'      => null,
        'fwd_to_director_by'      => null,
    ]);

    return back()->with('ok', 'Status diubah ke REVISI.');
}

// REJECT
public function reject(\App\Http\Requests\RejectRequest $r, \App\Models\Document $document)
{
    $this->authorize('reject', $document);

    $document->update([
        'status'                  => \App\Models\Document::ST_REJECTED,
        'keterangan'              => $r->keterangan,
        'approved_at'             => null,
        'approved_by'             => null,
        'director_signature_path' => null,
        'fwd_to_director_at'      => null,
        'fwd_to_director_by'      => null,
    ]);

    return back()->with('ok', 'Dokumen ditolak.');
}
    public function deliver(Request $r, Document $document)
    {
        // Legal/sekretaris saja (kalau pakai middleware role, baris ini opsional)
        if (!in_array($r->user()->role, ['head_legal','secretary','admin'])) abort(403);

        $document->forceFill([
            'delivered_by' => $r->user()->id,
            'delivered_at' => now(),
        ])->save();

        if (method_exists($document, 'unlockVisibilityIfNeeded')) {
            $document->unlockVisibilityIfNeeded();
        }

        return back()->with('ok', 'Dokumen diserahkan ke Unit.');
    }

    public function lockVisibility(Request $r, Document $document)
    {
        if (!in_array($r->user()->role, ['head_legal','secretary','admin'])) abort(403);

        // Jika kamu pakai kolom visibility_unlocked_at
        if (array_key_exists('visibility_unlocked_at', $document->getAttributes())) {
            $document->visibility_unlocked_at = null;
            $document->save();
        }

        return back()->with('ok', 'Detail untuk Unit disembunyikan.');
    }

    public function unlockVisibility(Request $r, Document $document)
    {
        if (!in_array($r->user()->role, ['head_legal','secretary','admin'])) abort(403);

        if (array_key_exists('visibility_unlocked_at', $document->getAttributes())) {
            $document->visibility_unlocked_at = now();
            $document->save();
        }

        return back()->with('ok', 'Detail untuk Unit ditampilkan.');
    }
}
