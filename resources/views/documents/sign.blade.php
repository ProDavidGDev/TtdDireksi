@extends('layouts.app')
@section('content')
@include('partials.alerts')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Finalisasi Direktur untuk Dokumen #{{ $document->id }}</h4>
  <a href="{{ route('documents.show', $document) }}" class="btn btn-outline-secondary">Kembali ke Detail</a>
</div>

<div class="row">
  <div class="col-lg-7">
    <div class="card mb-3 shadow-sm">
      <div class="card-header bg-white">
        <h5 class="mb-0">Pilih Tanda Tangan Digital</h5>
      </div>
      <div class="card-body">
        <p class="text-muted">Sistem menyediakan arsip tanda tangan direktur dalam dua warna. Pilih warna yang sesuai dengan kebutuhan dokumen.</p>
        @php
          $selectedColor = $document->signature_color;
          if (!$selectedColor || !isset($palette[$selectedColor])) {
              $selectedColor = array_key_first($palette);
          }
        @endphp
        <form method="post" action="{{ route('documents.sign_store', $document) }}" class="form-inline align-items-end flex-wrap">
          @csrf
          <div class="form-group mr-3 mb-3">
            <label class="mr-2">Warna</label>
            <select name="signature_color" class="form-control" data-preview-target="palette_preview">
              @foreach($palette as $color => $preset)
                <option value="{{ $color }}" data-preview="{{ isset($preset['data']) ? 'data:image/png;base64,'.$preset['data'] : '' }}" {{ $selectedColor === $color ? 'selected' : '' }}>
                  {{ ucfirst($color) }}
                </option>
              @endforeach
            </select>
          </div>
          <button class="btn btn-primary mb-3">Simpan Pilihan</button>
        </form>

        <div class="mt-2 text-center">
          <img id="palette_preview" src="{{ $selectedColor && isset($palette[$selectedColor]['data']) ? 'data:image/png;base64,'.$palette[$selectedColor]['data'] : '' }}" alt="Pratinjau tanda tangan" class="img-fluid {{ $selectedColor && isset($palette[$selectedColor]['data']) ? '' : 'd-none' }}" style="max-height:200px">
          <p class="small text-muted mb-0">Pratinjau tanda tangan sesuai warna yang dipilih.</p>
        </div>

        @if($document->director_signature_path)
          <div class="mt-4 text-center">
            <img src="{{ asset('storage/'.$document->director_signature_path) }}" alt="Tanda tangan Direktur" class="img-fluid" style="max-height:220px">
            <p class="small text-muted mb-0">File tersimpan otomatis di server dan siap ditempel oleh Kepala Legal/Sekretaris.</p>
          </div>
        @endif
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Ringkasan Dokumen</h5>
        <span class="badge badge-secondary">{{ $document->doc_type }} &bull; {{ $document->doc_pages }} lembar</span>
      </div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-sm-4">Keperluan</dt><dd class="col-sm-8">{{ $document->purpose }}</dd>
          <dt class="col-sm-4">Jenis Dokumen</dt><dd class="col-sm-8">{{ $document->doc_category ?? '-' }}</dd>
          <dt class="col-sm-4">Tanggal Dibutuhkan</dt><dd class="col-sm-8">{{ optional($document->needed_at)->format('d/m/Y') ?? '-' }}</dd>
          <dt class="col-sm-4">Status CITO</dt><dd class="col-sm-8">{{ $document->is_cito ? 'CITO (≤ 2 hari)' : 'Normal' }}</dd>
          <dt class="col-sm-4">Metode Penyelesaian</dt><dd class="col-sm-8">{{ $document->requiresQr() ? 'QR Code oleh Legal' : ($document->ttd_method === 'EKSTERNAL' ? 'Tanda tangan basah (oleh Legal)' : 'Tanda tangan digital otomatis') }}</dd>
        </dl>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card shadow-sm mb-3">
      <div class="card-header bg-white">
        <h5 class="mb-0">QR Code Verifikasi</h5>
      </div>
      <div class="card-body">
        @if($document->requiresQr())
          <p class="text-muted">Dokumen internal dengan lebih dari 20 lembar memerlukan QR code. QR menyimpan tautan verifikasi digital untuk Unit.</p>
          <form method="post" action="{{ route('documents.generate_qr', $document) }}" class="mb-3">
            @csrf
            <button class="btn btn-outline-primary">Generate / Refresh QR</button>
          </form>

          @if($document->qr_url)
            <div class="text-center">
              <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode($document->qr_url) }}" alt="QR Code" class="img-fluid mb-2">
              <div><a href="{{ $document->qr_url }}" target="_blank">Buka tautan verifikasi</a></div>
            </div>
          @endif
        @else
          <p class="text-muted mb-0">Dokumen ini tidak memerlukan QR code tambahan. Kepala Legal dapat langsung menggunakan tanda tangan digital yang tersimpan.</p>
        @endif
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h5 class="mb-0">Langkah Berikutnya</h5>
      </div>
      <div class="card-body">
        <ol class="mb-3">
          <li>Pastikan pilihan tanda tangan sesuai warna yang diminta.</li>
          <li>Untuk dokumen > 20 lembar, bagikan QR code ke Kepala Legal.</li>
          <li>Kembali ke halaman detail dan pilih <strong>Approve</strong> atau tindakan lain.</li>
        </ol>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  var select = document.querySelector('select[name="signature_color"]');
  var preview = document.getElementById('palette_preview');
  if (!select || !preview) {
    return;
  }

  function updatePreview() {
    var option = select.options[select.selectedIndex];
    if (!option) {
      preview.classList.add('d-none');
      return;
    }
    var data = option.getAttribute('data-preview');
    if (data) {
      preview.src = data;
      preview.classList.remove('d-none');
    } else {
      preview.classList.add('d-none');
    }
  }

  select.addEventListener('change', updatePreview);
  updatePreview();
});
</script>
@endpush
