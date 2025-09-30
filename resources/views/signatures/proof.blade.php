@extends('layouts.public')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0">Verifikasi Tanda Tangan Digital</h4>
        </div>
        <div class="card-body">
          <dl class="row mb-0">
            <dt class="col-sm-5">Nomor Dokumen</dt>
            <dd class="col-sm-7">{{ $document->id }}</dd>

            <dt class="col-sm-5">Tanggal</dt>
            <dd class="col-sm-7">{{ optional($document->approved_at)->timezone(config('app.timezone'))->format('d/m/Y') ?? '-' }}</dd>

            <dt class="col-sm-5">Waktu</dt>
            <dd class="col-sm-7">{{ optional($document->approved_at)->timezone(config('app.timezone'))->format('H:i') ?? '-' }} WIB</dd>

            <dt class="col-sm-5">Oleh</dt>
            <dd class="col-sm-7">dr. William Tanoyo, M.Kes.</dd>

            <dt class="col-sm-5">Keperluan</dt>
            <dd class="col-sm-7">{{ $document->purpose }}</dd>
          </dl>

          @if($document->director_signature_path)
            <div class="text-center mt-4">
              <img src="{{ asset('storage/'.$document->director_signature_path) }}" alt="Tanda tangan Direktur" class="img-fluid" style="max-height:180px">
              <p class="small text-muted mb-0">Tanda tangan diambil otomatis dari arsip sistem.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
