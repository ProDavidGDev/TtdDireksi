<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class SecretaryFinalizeController extends Controller
{
    public function finalize(Request $r, Document $document)
{
    $r->validate([
        'sec_status'            => 'required|in:PENDING,DONE,CANCEL',
        'released_at'           => 'nullable|date',
        'attachment_signed_url' => 'nullable|url',
    ]);

    if ($r->sec_status === 'DONE') {
        $r->validate([
            'released_at'           => 'required|date',
            'attachment_signed_url' => 'required|url',
        ]);
    }

    $document->forceFill([
        'sec_status'            => $r->sec_status,
        'released_at'           => $r->released_at,
        'attachment_signed_url' => $r->attachment_signed_url,
    ])->save();

    // jika DONE & tidak perlu stempel → sekretaris yang menyerahkan
    if (($document->is_stamped ?? false) === false && $document->sec_status === Document::SEC_DONE) {
        $document->forceFill([
            'delivered_by' => auth()->id(),
            'delivered_at' => now(),
        ])->save();
    }

    return back()->with('ok','Status akhir sekretaris disimpan.');
}
}
