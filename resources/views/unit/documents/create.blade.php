@extends('layouts.app')
@section('content')
@include('partials.alerts')

<h4>Ajukan Dokumen</h4>
<form method="post" action="{{ route('unit.documents.store') }}" enctype="multipart/form-data"> @csrf
  @include('documents._form') {{-- field umum: NIK, Nama, dst. --}}

  <hr>
  <h5 class="mb-2">Sumber Dokumen</h5>

  @php($sourceMode = old('source_mode', 'upload'))

  <div class="form-group">
    <div class="custom-control custom-radio custom-control-inline">
      <input class="custom-control-input" type="radio" name="source_mode" id="src_upload" value="upload"
             {{ $sourceMode === 'upload' ? 'checked' : '' }}>
      <label class="custom-control-label" for="src_upload">Upload dari perangkat</label>
    </div>
    <div class="custom-control custom-radio custom-control-inline">
      <input class="custom-control-input" type="radio" name="source_mode" id="src_link" value="link"
             {{ $sourceMode === 'link' ? 'checked' : '' }}>
      <label class="custom-control-label" for="src_link">Pakai tautan (Google Drive, dsb.)</label>
    </div>
  </div>

  <div id="link_warning" class="alert alert-warning" style="display:none">
    Pastikan tautan dapat diakses dan diunduh tanpa meminta izin terlebih dahulu.
  </div>

  <div id="box_upload">
    <div class="form-group">
      <label>File Dokumen</label>
      <input type="file" name="file_upload" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
      <small class="form-text text-muted">Maks 10MB. Format: PDF/DOC/DOCX/JPG/PNG.</small>
    </div>
  </div>

  <div id="box_link" style="display:none">
    <div class="form-group">
      <label>Tautan Dokumen</label>
      <input type="url" name="file_url" class="form-control" placeholder="https://drive.google.com/...."
             value="{{ old('file_url') }}">
    </div>
  </div>

  <button class="btn btn-primary">Kirim Pengajuan</button>
</form>

<script>
  (function () {
    var sharedLinkInput = document.querySelector('input[name="file_url"]');
    if (sharedLinkInput) {
      var sharedGroup = sharedLinkInput.closest('.form-group');
      if (sharedGroup) {
        sharedGroup.parentNode.removeChild(sharedGroup);
      }
      var stampSelect = document.querySelector('select[name="needs_stamp"]');
      if (stampSelect) {
        var stampGroup = stampSelect.closest('.form-group');
        if (stampGroup && !stampGroup.classList.contains('ml-auto')) {
          stampGroup.classList.add('ml-auto');
        }
      }
    }
  })();

  function toggleSource() {
    var checked = document.querySelector('input[name="source_mode"]:checked');
    var mode = checked ? checked.value : 'upload';
    document.getElementById('box_upload').style.display = (mode === 'upload') ? '' : 'none';
    document.getElementById('box_link').style.display   = (mode === 'link')   ? '' : 'none';
    document.getElementById('link_warning').style.display = (mode === 'link') ? '' : 'none';
  }
  document.getElementById('src_upload').onchange = toggleSource;
  document.getElementById('src_link').onchange   = toggleSource;
  toggleSource();
</script>
@endsection
