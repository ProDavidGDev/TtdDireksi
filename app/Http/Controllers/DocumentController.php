<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use App\Http\Requests\DocumentUpdateRequest;

class DocumentController extends Controller
{
    /** List dokumen (per role) */
    public function index(Request $r)
{
    $u = $r->user();
    $q = Document::query()->latest();

    if ($u->role === 'unit') {
        $q->where('created_by', $u->id);
    } elseif ($u->role === 'director') {
        // Direktur: hanya yang sudah diforward ke direktur
        $q->whereNotNull('fwd_to_director_at');
    } elseif ($u->role === 'secretary') {
        // Sekretaris: “mentah” + sudah dari Legal tapi belum ke Direktur
        $q->secretaryQueue();   // <— ini penggantinya
    } else {
        // head_legal/admin: bebas, tidak difilter
    }

    // (opsional) filter status dari query string
    if ($st = $r->get('status')) {
        $q->where('status', $st);
    }

    $documents = $q->paginate(20);
    return view('documents.index', compact('documents'));
}

    /** Redirect create ke form Unit */
    public function create()
    {
        if (auth()->user()->role === 'unit') {
            return redirect()->route('unit.documents.create');
        }
        abort(403, 'Hanya unit yang boleh membuat pengajuan.');
    }

    /** Detail dokumen */
    public function show(Request $r, Document $document)
    {
        // Policy 'view' MENENTUKAN apakah user boleh buka halaman detail sama sekali.
        // Untuk Unit: policy hanya mengizinkan ketika REJECTED/REVISI
        // atau ACCEPTED & sudah diserahkan (delivered_at).
        $this->authorize('view', $document);

        // Flag tambahan untuk Blade (selalu true untuk non-unit)
        $canViewDetail = true;
        if ($r->user()->role === 'unit') {
            $canViewDetail = $document->canBeViewedByUnit($r->user());
        }

        return view('documents.show', [
            'document'      => $document->fresh(),
            'canViewDetail' => $canViewDetail,
            'statusMessage' => $canViewDetail ? null : $document->statusMessageForUnit(),
        ]);
    }

    /** Edit (dibatasi per role) */
    public function edit(Document $document)
{
    $this->authorize('update', $document);  // <— biar konsisten
    return view('documents.edit', compact('document'));
}

    /** Update (validasi via FormRequest; guarded field aman) */
    public function update(DocumentUpdateRequest $r, Document $document)
{
    $u = $r->user();

    if ($u->role === 'unit') {
        // keamanan dasar
        if ($document->created_by !== $u->id) abort(403);
        if ($document->fwd_to_secretary_at) {
            return back()->with('err', 'Sudah diteruskan, tidak bisa diubah.');
        }

        // update field yang fillable (data unit)
        $data = $r->validated();

        $data['is_cito'] = Document::shouldMarkAsCito($data['needed_at'] ?? null);

        if ($r->hasFile('file_upload')) {
            $data['file_path'] = $r->file('file_upload')->store('documents', 'public');
        }
        $document->update($data);

        // reset status & bersihkan jejak proses (kolom guarded → forceFill)
        $document->forceFill([
            'status'                 => Document::ST_PENDING,
            'keterangan'             => null,
            'fwd_to_secretary_at'    => null,
            'fwd_to_secretary_by'    => null,
            'fwd_to_director_at'     => null,
            'fwd_to_director_by'     => null,
            'sec_status'             => Document::SEC_PENDING,
            'released_at'            => null,
            'attachment_signed_url'  => null,
            'is_stamped'             => null,
            'qr_required'            => false,   // boolean jangan NULL
            'qr_url'                 => null,
            'delivered_at'           => null,
            'delivered_by'           => null,
            'resubmitted_at'         => now(),
        ])->save();

        return redirect()
            ->route('documents.show', $document)
            ->with('ok', 'Perubahan disimpan. Pengajuan dikirim ulang & menunggu verifikasi.');
    }

    // (opsional) jika mau izinkan role lain pakai update umum:
    $document->update($r->validated());

    return redirect()
        ->route('documents.show', $document)
        ->with('ok', 'Dokumen diperbarui.');
}
    /** Rekap: pending/revisi/ditolak */
    public function rekap(Request $r)
{
    $u = $r->user();

    $q = Document::query()->latest();

    if ($u->role === 'director') {
        // Direktur hanya yang SUDAH diteruskan ke Direktur
        // dan statusnya bukan 'ACCEPTED' (masih proses / hasilnya REVISI/REJECTED)
        $q->whereNotNull('fwd_to_director_at')
          ->whereIn('status', ['PENDING','REVISI','REJECTED']);
    } elseif ($u->role === 'secretary') {
        $q->whereNotNull('fwd_to_secretary_at')
          ->whereIn('status', ['PENDING','REVISI','REJECTED']);
    } elseif ($u->role === 'unit') {
        $q->where('created_by', $u->id)
          ->whereIn('status', ['PENDING','REVISI','REJECTED']);
    } else {
        // head_legal / admin – biarkan rekap default
        $q->whereIn('status', ['PENDING','REVISI','REJECTED']);
    }

    $documents = $q->paginate(20);

    return view('documents.rekap', compact('documents'));
}
}
