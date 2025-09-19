@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-3">
        <a href="{{ route('review.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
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

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8"><span class="badge badge-info">{{ $statusLabels[$document->status] ?? $document->status }}</span></dd>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Catatan Direktur / Legal</div>
                <div class="card-body">
                    @if ($document->feedback_notes)
                        <p>{{ $document->feedback_notes }}</p>
                    @else
                        <p class="text-muted">Tidak ada catatan.</p>
                    @endif

                    @if ($document->feedback_file_path)
                        <p class="mb-0">Lampiran: <a href="{{ Storage::url($document->feedback_file_path) }}" target="_blank">Unduh</a></p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            @if (in_array($document->status, ['claimed_legal', 'claimed_secretary']))
                <div class="card mb-3">
                    <div class="card-header">Tindakan</div>
                    <div class="card-body">
                        <form action="{{ route('review.forward', $document) }}" method="post" class="mb-3">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block">Teruskan ke Direktur</button>
                        </form>
                        <form action="{{ route('review.return', $document) }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="return-notes">Catatan ke Unit</label>
                                <textarea name="notes" id="return-notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                                @error('notes')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <button type="submit" class="btn btn-outline-danger btn-block">Kembalikan ke Unit</button>
                        </form>
                    </div>
                </div>
            @endif

            @if (Auth::user()->role === 'legal' && $document->status === 'awaiting_stamp')
                <div class="card mb-3">
                    <div class="card-header">Penentuan Stempel & Tanda Tangan</div>
                    <div class="card-body">
                        <form action="{{ route('review.finalize', $document) }}" method="post" enctype="multipart/form-data" id="legal-finalize-form">
                            @csrf
                            <div class="form-group">
                                <label>Perlu Stempel Rumah Sakit?</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="needs_stamp" id="needs_stamp_yes" value="1" {{ old('needs_stamp') === '1' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="needs_stamp_yes">Ya</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="needs_stamp" id="needs_stamp_no" value="0" {{ old('needs_stamp') === '0' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="needs_stamp_no">Tidak</label>
                                </div>
                                @error('needs_stamp')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            @if ($document->requiresLegalSignature())
                                <div class="form-group">
                                    <label>Tanda Tangan Kepala Legal</label>
                                    <canvas id="legal-signature" class="border mb-2 w-100" style="height:200px;"></canvas>
                                    <input type="hidden" name="legal_signature_data" id="legal_signature_data">
                                    <button type="button" class="btn btn-sm btn-outline-secondary mb-2" id="legal-clear">Bersihkan</button>
                                    <p class="small text-muted mb-0">Atau unggah file tanda tangan (png/jpg).</p>
                                    <input type="file" name="legal_signature_file" class="form-control-file @error('legal_signature_file') is-invalid @enderror">
                                    @error('legal_signature_file')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                                    @error('legal_signature_data')<span class="text-danger small d-block">{{ $message }}</span>@enderror
                                </div>
                            @endif

                            <div class="form-group">
                                <label for="final-notes">Catatan</label>
                                <textarea name="notes" id="final-notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                                @error('notes')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Selesaikan</button>
                        </form>
                    </div>
                </div>
            @endif

            @if (Auth::user()->role === 'secretary' && $document->status === 'completed')
                <div class="card">
                    <div class="card-header">Perbarui Status</div>
                    <div class="card-body">
                        <form action="{{ route('review.status', $document) }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="status">Status Akhir</label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="completed">Selesai</option>
                                    <option value="pending">Pending</option>
                                    <option value="rejected">Ditolak</option>
                                </select>
                                @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group">
                                <label for="status_notes">Catatan</label>
                                <textarea name="notes" id="status_notes" rows="3" class="form-control @error('notes') is-invalid @enderror"></textarea>
                                @error('notes')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <button type="submit" class="btn btn-outline-primary btn-block">Simpan</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if (Auth::user()->role === 'legal' && $document->status === 'awaiting_stamp' && $document->requiresLegalSignature())
<script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var canvas = document.getElementById('legal-signature');
        if (!canvas) return;
        var signaturePad = new SignaturePad(canvas);
        var hiddenInput = document.getElementById('legal_signature_data');
        document.getElementById('legal-finalize-form').addEventListener('submit', function () {
            if (signaturePad && !signaturePad.isEmpty()) {
                hiddenInput.value = signaturePad.toDataURL();
            }
        });
        document.getElementById('legal-clear').addEventListener('click', function () {
            signaturePad.clear();
            hiddenInput.value = '';
        });
    });
</script>
@endif
@endpush
