@extends('layouts.app')
@section('content')
@include('partials.alerts')

<h4>Ajukan Dokumen</h4>
<form method="post" action="{{ route('unit.documents.store') }}" enctype="multipart/form-data">
  @csrf
  @include('documents._form', ['showFileUrl' => false]) {{-- field umum: NIK, Nama, dst. --}}

  <hr>
  <h5 class="mb-2">Sumber Dokumen</h5>
  @php($sourceMode = old('source_mode', 'upload'))

  <div class="form-group">
    <div class="custom-control custom-radio custom-control-inline">
      <input class="custom-control-input" type="radio" name="source_mode" id="src_upload" value="upload" {{ $sourceMode === 'upload' ? 'checked' : '' }}>
      <label class="custom-control-label" for="src_upload">Upload dari perangkat</label>
    </div>
    <div class="custom-control custom-radio custom-control-inline">
      <input class="custom-control-input" type="radio" name="source_mode" id="src_link" value="link" {{ $sourceMode === 'link' ? 'checked' : '' }}>
      <label class="custom-control-label" for="src_link">Pakai tautan (Google Drive, dsb.)</label>
    </div>
  </div>

  <div id="link_warning" class="alert alert-warning py-2 px-3 {{ $sourceMode === 'link' ? '' : 'd-none' }}">
    <strong>Perhatian!</strong> Pastikan tautan dapat diakses publik dan file dapat diunduh tanpa permintaan izin.
  </div>

  <div id="box_upload" style="{{ $sourceMode === 'upload' ? '' : 'display:none' }}">
    <div class="form-group">
      <label>File Dokumen</label>
      <input type="file" name="file_upload" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
      <small class="form-text text-muted">Maks 10MB. Format: PDF/DOC/DOCX/JPG/PNG.</small>
    </div>
  </div>

  <div id="box_link" style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
    <div class="form-group">
      <label>Tautan Dokumen</label>
      <input type="url" name="file_url" class="form-control" placeholder="https://drive.google.com/..." value="{{ old('file_url') }}">
    </div>
  </div>

  <button class="btn btn-primary">Kirim Pengajuan</button>
</form>

<script>
  (function () {
    function toggleSource(mode) {
      document.getElementById('box_upload').style.display = mode === 'upload' ? '' : 'none';
      document.getElementById('box_link').style.display = mode === 'link' ? '' : 'none';
      document.getElementById('link_warning').classList.toggle('d-none', mode !== 'link');
    }

    var radios = document.querySelectorAll('input[name="source_mode"]');
    radios.forEach(function (radio) {
      radio.addEventListener('change', function (event) {
        toggleSource(event.target.value);
      });
    });

    var checked = document.querySelector('input[name="source_mode"]:checked');
    toggleSource(checked ? checked.value : 'upload');
  })();
</script>
@endsection
