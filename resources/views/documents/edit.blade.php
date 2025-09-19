@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Perbarui Dokumen</span>
                    <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('documents.update', $document) }}" method="post" enctype="multipart/form-data" id="document-form">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="title">Judul Dokumen</label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $document->title) }}" required>
                            @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="purpose">Keperluan</label>
                            <input type="text" name="purpose" id="purpose" class="form-control @error('purpose') is-invalid @enderror" value="{{ old('purpose', $document->purpose) }}" required>
                            @error('purpose')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="purpose_description">Penjelasan Keperluan</label>
                            <textarea name="purpose_description" id="purpose_description" rows="3" class="form-control @error('purpose_description') is-invalid @enderror">{{ old('purpose_description', $document->purpose_description) }}</textarea>
                            @error('purpose_description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="document_type">Jenis Dokumen</label>
                                <select name="document_type" id="document_type" class="form-control @error('document_type') is-invalid @enderror" required>
                                    <option value="internal" {{ old('document_type', $document->document_type) === 'internal' ? 'selected' : '' }}>Internal</option>
                                    <option value="eksternal" {{ old('document_type', $document->document_type) === 'eksternal' ? 'selected' : '' }}>Eksternal</option>
                                </select>
                                @error('document_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-3">
                                <label for="page_count">Jumlah Lembar</label>
                                <input type="number" min="1" name="page_count" id="page_count" class="form-control @error('page_count') is-invalid @enderror" value="{{ old('page_count', $document->page_count) }}" required>
                                @error('page_count')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-3">
                                <label for="sk_date">Tanggal SK / Protap</label>
                                <input type="date" name="sk_date" id="sk_date" class="form-control @error('sk_date') is-invalid @enderror" value="{{ old('sk_date', optional($document->sk_date)->format('Y-m-d')) }}">
                                @error('sk_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Metode Pengajuan</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="submission_type" id="submission_type_file" value="file" {{ old('submission_type', $document->submission_type) === 'file' ? 'checked' : '' }}>
                                <label class="form-check-label" for="submission_type_file">Upload File</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="submission_type" id="submission_type_link" value="link" {{ old('submission_type', $document->submission_type) === 'link' ? 'checked' : '' }}>
                                <label class="form-check-label" for="submission_type_link">Kirim Link</label>
                            </div>
                            @error('submission_type')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group" id="file-input-group">
                            <label for="document_file">File Dokumen</label>
                            <input type="file" name="document_file" id="document_file" class="form-control-file @error('document_file') is-invalid @enderror">
                            @if ($document->document_file_path)
                                <p class="mt-2">File saat ini: <a href="{{ Storage::url($document->document_file_path) }}" target="_blank">Unduh</a></p>
                            @endif
                            <small class="form-text text-muted">Format yang diizinkan: pdf, doc, docx, xls, xlsx, ppt, pptx. Maksimal 20MB.</small>
                            @error('document_file')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group d-none" id="link-input-group">
                            <label for="document_link">Link Dokumen</label>
                            <input type="url" name="document_link" id="document_link" class="form-control @error('document_link') is-invalid @enderror" value="{{ old('document_link', $document->document_link) }}">
                            @error('document_link')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleSubmission() {
        var isFile = document.getElementById('submission_type_file').checked;
        document.getElementById('file-input-group').classList.toggle('d-none', !isFile);
        document.getElementById('link-input-group').classList.toggle('d-none', isFile);
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('input[name="submission_type"]').forEach(function (input) {
            input.addEventListener('change', toggleSubmission);
        });
        toggleSubmission();
    });
</script>
@endpush
