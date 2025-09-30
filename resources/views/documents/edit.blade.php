@extends('layouts.app')
@section('content')
@include('partials.alerts')

<h4>Edit Dokumen #{{ $document->id }}</h4>

<form method="post" action="{{ route('documents.update', $document) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  @include('documents._form', ['document' => $document])

  {{-- Sumber dokumen saat EDIT (opsional): upload baru --}}
  <div class="form-group">
    <label>Upload File (opsional, jika ingin mengganti)</label>
    <input type="file" name="file_upload" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
    <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti file.</small>
  </div>

  <button class="btn btn-primary">Simpan Perubahan</button>
</form>
@endsection

