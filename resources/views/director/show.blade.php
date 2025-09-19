@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-3">
        <a href="{{ route('director.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">Informasi Dokumen</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Judul</dt>
                        <dd class="col-sm-8">{{ $document->title }}</dd>

                        <dt class="col-sm-4">Unit</dt>
                        <dd class="col-sm-8">{{ $document->unit->name ?? 'Tidak diketahui' }}</dd>

                        <dt class="col-sm-4">Keperluan</dt>
                        <dd class="col-sm-8">{{ $document->purpose }}</dd>

                        <dt class="col-sm-4">Penjelasan</dt>
                        <dd class="col-sm-8">{{ $document->purpose_description ?? '-' }}</dd>

                        <dt class="col-sm-4">Jenis</dt>
                        <dd class="col-sm-8 text-capitalize">{{ $document->document_type }}</dd>

                        <dt class="col-sm-4">Jumlah Lembar</dt>
                        <dd class="col-sm-8">{{ $document->page_count }}</dd>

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

            <div class="card">
                <div class="card-header">Riwayat Singkat</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($recentLogs as $log)
                            <li class="list-group-item">
                                <strong>{{ ucfirst($log->action) }}</strong> - {{ $log->message }}
                                <div class="small text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</div>
                            </li>
                        @empty
                            <li class="list-group-item text-muted text-center">Belum ada riwayat.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">Setujui Dokumen</div>
                <div class="card-body">
                    <form action="{{ route('director.approve', $document) }}" method="post" id="approve-form">
                        @csrf
                        @if ($requiresSignature)
                            <div class="form-group">
                                <label>Tanda Tangan Digital</label>
                                <canvas id="director-signature" class="border mb-2 w-100" style="height:200px;"></canvas>
                                <input type="hidden" name="signature_data" id="signature_data">
                                <button type="button" id="clear-signature" class="btn btn-sm btn-outline-secondary mb-2">Bersihkan</button>
                                <p class="small text-muted mb-0">Gunakan mouse atau layar sentuh untuk menandatangani.</p>
                                @error('signature_data')<span class="text-danger small d-block">{{ $message }}</span>@enderror
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="approve-notes">Catatan (opsional)</label>
                            <textarea name="notes" id="approve-notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                            @error('notes')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="btn btn-success btn-block">Setujui</button>
                    </form>
                    @if ($document->requiresQrCode())
                        <p class="small text-muted mt-2">Dokumen ini akan mendapatkan QR Code dengan informasi tanda tangan.</p>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Minta Revisi</div>
                <div class="card-body">
                    <form action="{{ route('director.revision', $document) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="revision-notes">Catatan Revisi</label>
                            <textarea name="notes" id="revision-notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                            @error('notes')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="revision-file">Lampiran (opsional)</label>
                            <input type="file" name="feedback_file" id="revision-file" class="form-control-file @error('feedback_file') is-invalid @enderror">
                            @error('feedback_file')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="btn btn-outline-warning btn-block">Kirim Revisi</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Tolak Dokumen</div>
                <div class="card-body">
                    <form action="{{ route('director.reject', $document) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="reject-notes">Alasan Penolakan</label>
                            <textarea name="notes" id="reject-notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                            @error('notes')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="reject-file">Lampiran (opsional)</label>
                            <input type="file" name="feedback_file" id="reject-file" class="form-control-file @error('feedback_file') is-invalid @enderror">
                            @error('feedback_file')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="btn btn-outline-danger btn-block">Tolak</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if ($requiresSignature)
<script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var canvas = document.getElementById('director-signature');
        if (!canvas) return;
        var signaturePad = new SignaturePad(canvas);
        var hiddenInput = document.getElementById('signature_data');
        document.getElementById('approve-form').addEventListener('submit', function () {
            if (!signaturePad.isEmpty()) {
                hiddenInput.value = signaturePad.toDataURL();
            }
        });
        document.getElementById('clear-signature').addEventListener('click', function () {
            signaturePad.clear();
            hiddenInput.value = '';
        });
    });
</script>
@endif
@endpush
