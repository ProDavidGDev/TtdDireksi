@extends('layouts.app')
@section('content')
@include('partials.alerts')

<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">Ajukan Dokumen</h4>
</div>

<form method="post" action="{{ route('unit.documents.store') }}" enctype="multipart/form-data" class="mb-5">
  @csrf

  <div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-0 pb-0">
      <h5 class="card-title mb-0">Informasi Dokumen</h5>
      <p class="text-muted small mb-0">Lengkapi data dasar dokumen yang membutuhkan tanda tangan.</p>
    </div>
    <div class="card-body">
      @include('documents._form', ['showFileUrl' => false]) {{-- field umum: NIK, Nama, dst. --}}
    </div>
  </div>

  @php($sourceMode = old('source_mode', 'upload'))

  <div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-0 pb-0">
      <h5 class="card-title mb-0">Sumber Dokumen</h5>
      <p class="text-muted small mb-0">Pilih bagaimana dokumen dikirimkan. Pastikan file dapat dibaca dengan jelas.</p>
    </div>
    <div class="card-body">
      <div class="form-group mb-4">
        <div class="custom-control custom-radio mb-2">
          <input class="custom-control-input" type="radio" name="source_mode" id="src_upload" value="upload"
                 {{ $sourceMode === 'upload' ? 'checked' : '' }}>
          <label class="custom-control-label font-weight-bold" for="src_upload">Upload dari perangkat</label>
          <small class="form-text text-muted">Unggah dokumen dari komputer Anda (PDF, DOC/DOCX, JPG, atau PNG).</small>
        </div>
        <div class="custom-control custom-radio">
          <input class="custom-control-input" type="radio" name="source_mode" id="src_link" value="link"
                 {{ $sourceMode === 'link' ? 'checked' : '' }}>
          <label class="custom-control-label font-weight-bold" for="src_link">Pakai tautan (Google Drive, dsb.)</label>
          <small class="form-text text-muted">Pastikan akses dibuka tanpa perlu permintaan izin.</small>
        </div>
      </div>

      <div id="link_warning" class="alert alert-warning py-2 px-3" style="display:none">
        <strong>Perhatian!</strong> Pastikan tautan dapat diakses publik dan file dapat diunduh langsung.
      </div>

      <div id="box_upload">
        <div class="form-group mb-0">
          <label class="font-weight-bold">File Dokumen</label>
          <div class="custom-file">
            <input type="file" name="file_upload" class="custom-file-input" id="file_upload"
                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
            <label class="custom-file-label" for="file_upload">Pilih file...</label>
          </div>
          <small class="form-text text-muted">Ukuran maksimum 10MB.</small>
        </div>
      </div>

      <div id="box_link" style="display:none">
        <div class="form-group mb-0">
          <label class="font-weight-bold" for="file_url_input">Tautan Dokumen</label>
          <input type="url" id="file_url_input" name="file_url" class="form-control" placeholder="https://drive.google.com/..."
                 value="{{ old('file_url') }}">
        </div>
      </div>
    </div>
  </div>

  <div class="text-right">
    <button class="btn btn-primary px-4">Kirim Pengajuan</button>
  </div>
</form>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var uploadRadio = document.getElementById('src_upload');
    var linkRadio = document.getElementById('src_link');
    var linkWarning = document.getElementById('link_warning');
    var uploadBox = document.getElementById('box_upload');
    var linkBox = document.getElementById('box_link');

    function toggleSource() {
      var mode = uploadRadio.checked ? 'upload' : 'link';
      uploadBox.style.display = mode === 'upload' ? '' : 'none';
      linkBox.style.display = mode === 'link' ? '' : 'none';
      linkWarning.style.display = mode === 'link' ? '' : 'none';
    }

    uploadRadio.addEventListener('change', toggleSource);
    linkRadio.addEventListener('change', toggleSource);
    toggleSource();

    if (window.bsCustomFileInput) {
      window.bsCustomFileInput.init();
    }
  });
</script>
@endsection
