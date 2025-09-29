<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class TriageController extends Controller
{
    // Antrian Legal: semua yang belum diforward ke Sekretaris
    public function queueLegal(Request $r)
    {
        $docs = Document::legalTriage()->latest()->paginate(20);
        return view('triage.queue', [
            'role' => 'head_legal',
            'docs_initial' => $docs,   // tabel 1
            'docs_waiting' => collect() // tidak dipakai di halaman legal
        ]);
    }

    // Antrian Sekretaris: 2 bagian
    // - initial: belum diforward siap di-approve + langsung forward ke Direktur
    // - waiting: sudah dari Legal, menunggu forward ke Direktur
    
public function queueSecretary(Request $r)
    {
        // Antrian sekretaris: baru (belum ke siapa pun) + sudah dari legal tapi belum ke direktur
        $nowQueue = Document::query()
            ->orderByDesc('submitted_at')
            ->where(function ($q) {
                $q->whereNull('fwd_to_secretary_at')->whereNull('fwd_to_director_at')
                  ->orWhere(function ($x) {
                      $x->whereNotNull('fwd_to_secretary_at')->whereNull('fwd_to_director_at');
                  });
            })
            ->paginate(20, ['*'], 'queue');

        // Riwayat: sudah pernah ke direktur (apapun status akhirnya)
        $history = Document::query()
            ->orderByDesc('submitted_at')
            ->whereNotNull('fwd_to_director_at')
            ->paginate(20, ['*'], 'history');

        return view('triage.secretary', compact('nowQueue', 'history'));
    }

    // === Aksi ===

    // Legal approve -> forward ke Sekretaris
    // LEGAL -> SEKRETARIS
public function forwardToSecretary(Document $document)
{
    $document->forceFill([
        'fwd_to_secretary_by' => auth()->id(),
        'fwd_to_secretary_at' => now(),
    ])->save();

    return back()->with('ok', 'Disetujui Legal & diteruskan ke Sekretaris.');
}

// SEKRETARIS -> DIREKTUR
public function forwardToDirector(Request $r, Document $document)
    {
        // pastikan user memang boleh
        $this->authorize('forwardToDirector', $document);

        // kalau dokumen belum “resmi” sampai sekretaris, set dulu jejak ke sekretaris
        if (is_null($document->fwd_to_secretary_at)) {
            $document->forceFill([
                'fwd_to_secretary_at' => now(),
                'fwd_to_secretary_by' => $r->user()->id,
            ]);
        }

        // tandai diteruskan ke direktur
        $document->forceFill([
            'fwd_to_director_at' => now(),
            'fwd_to_director_by' => $r->user()->id,
        ])->save();

        return back()->with('ok', 'Disetujui Sekretaris & diteruskan ke Direktur.');
    }

    public function returnToUnit(Request $r, Document $document)
    {
        // optional: $this->authorize('returnToUnit', $document);
        $r->validate([
            'keterangan' => 'required|string|max:1000',
        ]);

        // Karena 'status' digarda di model, pakai forceFill (atau set property manual)
        $document->forceFill([
            'status'                 => Document::ST_REJECTED, // <-- ubah status
            'keterangan'             => $r->keterangan,        // alasan penolakan
            // pastikan tidak lagi diteruskan ke siapa pun
            'fwd_to_secretary_by'    => null,
            'fwd_to_secretary_at'    => null,
            'fwd_to_director_by'     => null,
            'fwd_to_director_at'     => null,
            // bersihkan jejak finalisasi sekretaris (kalau ada)
            'sec_status'             => Document::SEC_PENDING,
            'released_at'            => null,
            'attachment_signed_url'  => null,
        ])->save();

        // REJECTED harus langsung bisa dilihat Unit
        if (method_exists($document, 'unlockVisibilityIfNeeded')) {
            $document->unlockVisibilityIfNeeded();
        }

        return back()->with('ok', 'Dokumen dikembalikan ke Unit dengan catatan.');
    }
}

