<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Http\Requests\DocumentStoreRequest;
use Illuminate\Http\Request;

class UnitDocumentController extends Controller
{
    public function index()
    {
        $documents = Document::where('created_by', auth()->id())
            ->latest()->paginate(15);

        return view('unit.documents.index', compact('documents'));
    }

    public function create()
    {
        return view('unit.documents.create');
    }

    // ====== HANYA SATU store() ======
    public function store(DocumentStoreRequest $r)
    {
        $data = $r->validated();

        // Waktu pengajuan diisi otomatis (WIB)
        $data['submitted_at']   = now();
        $data['sk_protap_date'] = $data['sk_protap_date'] ?? null;
        $data['needed_at']      = $data['needed_at'] ?? null;

        // WAJIB: isi kolom pemilik pengajuan
        $data['created_by']  = $r->user()->id;
        $data['submitted_by'] = $r->user()->id;

        $uploaded = false;
        if ($r->hasFile('file_upload')) {
            $path = $r->file('file_upload')->store('documents', 'public');
            $data['file_path'] = $path;
            $uploaded = true;
        }

        unset($data['file_upload']);

        if (!$uploaded) {
            $data['file_path'] = $data['file_path'] ?? null;
        }

        $data['is_cito'] = Document::shouldMarkAsCito($data['needed_at'] ?? null);

        Document::create($data);

        return redirect()
            ->route('unit.documents.index')
            ->with('ok', 'Pengajuan terkirim.');
    }
}