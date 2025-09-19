@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Detail Dokumen</span>
                    <div>
                        <a href="{{ route('documents.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                        @if (in_array($document->status, ['submitted', 'revision', 'returned_to_unit']))
                            <a href="{{ route('documents.edit', $document) }}" class="btn btn-sm btn-primary">Perbarui</a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Judul</dt>
                        <dd class="col-sm-8">{{ $document->title }}</dd>

                        <dt class="col-sm-4">Keperluan</dt>
                        <dd class="col-sm-8">{{ $document->purpose }}</dd>

                        <dt class="col-sm-4">Penjelasan</dt>
                        <dd class="col-sm-8">{{ $document->purpose_description ?? '-' }}</dd>

                        <dt class="col-sm-4">Jenis Dokumen</dt>
                        <dd class="col-sm-8 text-capitalize">{{ $document->document_type }}</dd>

                        <dt class="col-sm-4">Jumlah Lembar</dt>
                        <dd class="col-sm-8">{{ $document->page_count }}</dd>

                        <dt class="col-sm-4">Tanggal SK / Protap</dt>
                        <dd class="col-sm-8">{{ optional($document->sk_date)->format('d/m/Y') ?? '-' }}</dd>

                        <dt class="col-sm-4">Metode</dt>
                        <dd class="col-sm-8 text-capitalize">{{ $document->submission_type }}</dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8"><span class="badge badge-info">{{ $statusLabels[$document->status] ?? $document->status }}</span></dd>

                        <dt class="col-sm-4">Dokumen</dt>
                        <dd class="col-sm-8">
                            @if ($document->submission_type === 'file' && $document->document_file_path)
                                <a href="{{ Storage::url($document->document_file_path) }}" target="_blank">Unduh File</a>
                            @elseif ($document->document_link)
                                <a href="{{ $document->document_link }}" target="_blank">Buka Link</a>
                            @else
                                -
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Catatan</div>
                <div class="card-body">
                    @if ($document->feedback_notes)
                        <p>{{ $document->feedback_notes }}</p>
                    @else
                        <p class="text-muted">Belum ada catatan.</p>
                    @endif

                    @if ($document->feedback_file_path)
                        <p class="mb-0">Lampiran revisi/penolakan: <a href="{{ Storage::url($document->feedback_file_path) }}" target="_blank">Unduh</a></p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">Riwayat Aktivitas</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($document->logs as $log)
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>{{ ucfirst($log->action) }}</strong>
                                        <div class="small text-muted">{{ $log->message }}</div>
                                        <div class="small">Oleh: {{ optional($log->user)->name ?? 'Sistem' }}</div>
                                    </div>
                                    <span class="text-muted small">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">Belum ada aktivitas.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">Informasi Tambahan</div>
                <div class="card-body">
                    <p class="mb-1"><strong>Diajukan</strong><br>{{ $document->created_at->format('d/m/Y H:i') }}</p>
                    <p class="mb-1"><strong>Diperbarui</strong><br>{{ $document->updated_at->format('d/m/Y H:i') }}</p>
                    @if ($document->completed_at)
                        <p class="mb-1"><strong>Selesai</strong><br>{{ $document->completed_at->format('d/m/Y H:i') }}</p>
                    @endif
                    @if ($document->needs_stamp !== null)
                        <p class="mb-0"><strong>Stempel Rumah Sakit</strong><br>{{ $document->needs_stamp ? 'Diperlukan' : 'Tidak diperlukan' }}</p>
                    @endif
                </div>
            </div>
            @if ($document->director_signature_path)
                <div class="card mb-3">
                    <div class="card-header">Tanda Tangan Direktur</div>
                    <div class="card-body text-center">
                        <img src="{{ Storage::url($document->director_signature_path) }}" alt="Tanda tangan direktur" class="img-fluid mb-2">
                        <div>
                            <a href="{{ Storage::url($document->director_signature_path) }}" class="btn btn-sm btn-outline-primary" download>Unduh JPG</a>
                        </div>
                    </div>
                </div>
            @endif
            @if ($document->qr_code_path)
                <div class="card">
                    <div class="card-header">QR Code Tanda Tangan</div>
                    <div class="card-body text-center">
                        <img src="{{ Storage::url($document->qr_code_path) }}" alt="QR Code" class="img-fluid mb-2">
                        <p class="small">Pindai untuk melihat detail tanda tangan direktur.</p>
                        <a href="{{ route('signature.info', $document) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Lihat Detail</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
