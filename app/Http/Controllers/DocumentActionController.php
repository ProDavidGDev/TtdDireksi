<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ReviseRequest;
use App\Http\Requests\RejectRequest;

class DocumentActionController extends Controller
{
    public function signForm(Document $document)
    {
        // hanya bisa kalau sudah diforward ke Direktur
        if (is_null($document->fwd_to_director_at)) abort(403);
        return view('documents.sign', compact('document'));
    }

    public function signStore(Request $r, Document $document)
    {
        $r->validate(['signature_data' => 'required|string']); // base64 PNG dari canvas

        $data = $r->input('signature_data');
        // Terima dataURL "data:image/png;base64,...." atau langsung base64
        if (strpos($data, 'base64,') !== false) {
            $data = substr($data, strpos($data, 'base64,') + 7);
        }

        $png = base64_decode($data);
        if ($png === false) {
            return back()->with('err','Gagal memproses data tanda tangan.');
        }

        $dir = 'signatures';
        $filename = 'sign_'.$document->id.'_'.time().'.png';
        Storage::disk('public')->put($dir.'/'.$filename, $png);

        // simpan path tanpa approve
        $document->forceFill([
            'director_signature_path' => $dir.'/'.$filename,
        ])->save();

        return back()->with('ok','Tanda tangan disimpan di server. Anda juga bisa mengunduh PNG dari halaman ini.');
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
