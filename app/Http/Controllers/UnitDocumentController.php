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

        // fallback jika kosong
        $data['submitted_at']   = $data['submitted_at']   ?? now();
        $data['sk_protap_date'] = $data['sk_protap_date'] ?? null;

        // WAJIB: isi kolom pemilik pengajuan
        $data['created_by']  = $r->user()->id;
        $data['submitted_by'] = $r->user()->id;

        // simpan file jika user upload file
        if ($r->hasFile('file_upload')) {
            $path = $r->file('file_upload')->store('documents', 'public');
            $data['file_path'] = $path;
        }

        // kalau user memilih pakai tautan saja, pastikan file_path null
        if (!isset($data['file_upload'])) {
            $data['file_path'] = $data['file_path'] ?? null;
        }

        $data['is_cito'] = Document::shouldMarkAsCito($data['needed_at'] ?? null);

        Document::create($data);

        return redirect()
            ->route('unit.documents.index')
            ->with('ok', 'Pengajuan terkirim.');
    }
}