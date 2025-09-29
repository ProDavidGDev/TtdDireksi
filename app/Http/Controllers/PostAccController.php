<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class PostAccController extends Controller
{
    public function store(Request $r, Document $document)
{
    $r->validate([
        'approval_place' => 'required|string',
        'approved_at'    => 'required|date',
        'ttd_method'     => 'required|in:INTERNAL,EKSTERNAL',
        'pic'            => 'nullable|string',
        'is_stamped'     => 'required|boolean',
        'qr_url'         => 'nullable|url',
    ]);

    // aman: banyak kolom di-guarded
    $document->forceFill([
        'approval_place' => $r->approval_place,
        'approved_at'    => $r->approved_at,
        'ttd_method'     => $r->ttd_method,
        'pic'            => $r->pic,
        'is_stamped'     => (bool)$r->is_stamped,
        // jangan biarkan NULL (hindari error NOT NULL)
        'qr_required'    => (bool) ($document->doc_pages > 20 && $r->ttd_method === 'INTERNAL'),
        'qr_url'         => $r->qr_url,
    ])->save();

    return back()->with('ok', 'Detail pasca-ACC disimpan.');
}

    public function deliver(Document $document)
    {
        // hanya Kepala Legal, wajib berstempel, belum diserahkan
        if (auth()->user()->role !== 'head_legal') abort(403);
        if (!$document->is_stamped) abort(403);
        if ($document->delivered_at) return back()->with('ok','Dokumen sudah diserahkan.');

        $document->forceFill([
            'delivered_by' => auth()->id(),
            'delivered_at' => now(),
        ])->save();

        return back()->with('ok','Dokumen telah diserahkan ke Unit oleh Kepala Legal.');
    }
}
