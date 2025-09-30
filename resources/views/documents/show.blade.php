@extends('layouts.app')

@section('content')
@include('partials.alerts')

@php
  $role = auth()->user()->role ?? '-';
  // Aman kalau relasi deliveredBy belum ada
  $deliveredByName = method_exists($document, 'deliveredBy')
      ? (optional($document->deliveredBy)->name ?? null)
      : null;
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Detail Dokumen #{{ $document->id }}</h4>
  <span class="badge {{ $document->status_badge_class }}">{{ $document->status }}</span>
</div>

{{-- ======================== RINGKASAN UTAMA ======================== --}}
<div class="card mb-3">
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <dl class="row mb-0">
          <dt class="col-sm-5">Timestamp Pengajuan</dt><dd class="col-sm-7">{{ $document->submitted_at }}</dd>
          <dt class="col-sm-5">NIK</dt><dd class="col-sm-7">{{ $document->employee_nik ?: '-' }}</dd>
          <dt class="col-sm-5">Nama</dt><dd class="col-sm-7">{{ $document->employee_name ?: '-' }}</dd>
          <dt class="col-sm-5">Unit</dt><dd class="col-sm-7">{{ $document->unit_name ?: '-' }}</dd>
          <dt class="col-sm-5">Jenis Dokumen</dt><dd class="col-sm-7">{{ $document->doc_type }}</dd>
          <dt class="col-sm-5">Kategori</dt><dd class="col-sm-7">{{ $document->doc_category ?? '-' }}</dd>
          <dt class="col-sm-5">Kategori Dokumen</dt><dd class="col-sm-7">{{ $document->doc_category }}</dd>
          <dt class="col-sm-5">Status CITO</dt>
          <dd class="col-sm-7">
            @if($document->is_cito)
              <span class="badge badge-danger">CITO</span>
            @else
              <span class="badge badge-secondary">Reguler</span>
            @endif
          </dd>
          <dt class="col-sm-5">Jumlah Lembar</dt><dd class="col-sm-7">{{ $document->doc_pages }}</dd>
        </dl>
      </div>
      <div class="col-md-6">
        <dl class="row mb-0">
          <dt class="col-sm-5">Keperluan</dt><dd class="col-sm-7">{{ $document->purpose }}</dd>
          <dt class="col-sm-5">Penjelasan</dt><dd class="col-sm-7">{{ $document->purpose_detail ?: '-' }}</dd>
          <dt class="col-sm-5">SK/Protap</dt><dd class="col-sm-7">{{ $document->sk_protap_date ?: '-' }}</dd>
          <dt class="col-sm-5">Tanggal Dibutuhkan</dt><dd class="col-sm-7">{{ optional($document->needed_at)->format('d/m/Y') ?? '-' }}</dd>
          <dt class="col-sm-5">Status CITO</dt><dd class="col-sm-7">{{ $document->is_cito ? 'CITO (≤ 2 hari)' : 'Normal' }}</dd>
          <dt class="col-sm-5">Tanggal Dibutuhkan</dt><dd class="col-sm-7">{{ $document->needed_at ? $document->needed_at->format('Y-m-d') : '-' }}</dd>
          <dt class="col-sm-5">Perlu Stempel</dt><dd class="col-sm-7">{{ $document->needs_stamp ? 'Ya' : 'Tidak' }}</dd>

          <dt class="col-sm-5">Sumber Dokumen</dt>
          <dd class="col-sm-7">
            @if($document->file_path)
              <a href="{{ asset('storage/'.$document->file_path) }}" target="_blank">Lihat File</a>
            @elseif($document->file_url)
              <a href="{{ $document->file_url }}" target="_blank">Lihat Tautan</a>
            @else
              -
            @endif
          </dd>
        </dl>
      </div>
    </div>
  </div>
</div>

{{-- ======================== CATATAN REVISI/REJECTED ======================== --}}
@if($document->status === 'REVISI' && $document->keterangan)
  <div class="alert alert-danger">
    <strong>Catatan Revisi:</strong> {{ $document->keterangan }}
  </div>
@endif

@if($document->status === 'REJECTED' && $document->keterangan)
  <div class="alert alert-danger">
    <strong>Alasan Penolakan:</strong> {{ $document->keterangan }}
  </div>
@endif

{{-- ======================== INFO VISIBILITAS/ PENYERAHAN ======================== --}}
@if($role !== 'unit')
  @if($document->delivered_at)
    <div class="alert alert-success">
      <strong>Diserahkan ke Unit:</strong>
      {{ $document->delivered_at }}
      @if($deliveredByName) oleh {{ $deliveredByName }} @elseif(!empty($document->delivered_by)) oleh #{{ $document->delivered_by }} @endif
    </div>
  @else
    <div class="alert alert-warning">
      <strong>Detail untuk Unit disembunyikan.</strong>
      Unit baru bisa melihat detail setelah dokumen <em>diserahkan</em>.
    </div>
  @endif
@endif

{{-- ======================== RINGKASAN ACC DIREKTUR ======================== --}}
@if($document->status === 'ACCEPTED')
  <div class="card mb-3">
    <div class="card-body">
      <h5 class="mb-3">Persetujuan Direktur</h5>
      <dl class="row mb-0">
        <dt class="col-sm-3">Tempat</dt><dd class="col-sm-9">{{ $document->approval_place ?: '-' }}</dd>
        <dt class="col-sm-3">Waktu</dt><dd class="col-sm-9">{{ $document->approved_at ?: '-' }}</dd>
        <dt class="col-sm-3">Jenis TTD</dt><dd class="col-sm-9">{{ $document->ttd_method ?: '-' }}</dd>
        <dt class="col-sm-3">Warna TTD</dt><dd class="col-sm-9">{{ $document->signature_color ? ucfirst($document->signature_color) : '-' }}</dd>

        <dt class="col-sm-3">TTD Direktur (PNG)</dt>
        <dd class="col-sm-9">
          @if($document->director_signature_path)
            <img src="{{ asset('storage/'.$document->director_signature_path) }}" alt="TTD" class="img-fluid" style="max-height:150px">
            <div><a target="_blank" href="{{ asset('storage/'.$document->director_signature_path) }}">Download PNG</a></div>
          @else
            -
          @endif
        </dd>

        <dt class="col-sm-3">PIC</dt><dd class="col-sm-9">{{ $document->pic ?: '-' }}</dd>
        <dt class="col-sm-3">Stempel RS</dt>
        <dd class="col-sm-9">
          @if(is_null($document->is_stamped)) -
          @else {{ $document->is_stamped ? 'Yes' : 'No' }} @endif
        </dd>
        <dt class="col-sm-3">QR Diperlukan?</dt><dd class="col-sm-9">{{ $document->qr_required ? 'Ya' : 'Tidak' }}</dd>
        <dt class="col-sm-3">QR URL</dt>
        <dd class="col-sm-9">
          @if($document->qr_url)
            <a href="{{ $document->qr_url }}" target="_blank">Lihat</a>
          @else
            -
          @endif
        </dd>
      </dl>
    </div>
  </div>
@endif

{{-- ======================== STATUS SEKRETARIS ======================== --}}
@if($document->sec_status)
  <div class="card mb-3">
    <div class="card-body">
      <h5 class="mb-3">Status Sekretaris</h5>
      <dl class="row mb-0">
        <dt class="col-sm-3">Status</dt>
        <dd class="col-sm-9"><span class="badge {{ $document->sec_status_badge_class }}">{{ $document->sec_status }}</span></dd>

        <dt class="col-sm-3">Waktu Release</dt>
        <dd class="col-sm-9">{{ $document->released_at ?: '-' }}</dd>

        <dt class="col-sm-3">Lampiran Hasil TTD</dt>
        <dd class="col-sm-9">
          @if($document->attachment_signed_url)
            <a target="_blank" href="{{ $document->attachment_signed_url }}">Lihat</a>
          @else
            -
          @endif
        </dd>
      </dl>
    </div>
  </div>
@endif

{{-- ======================== AKSI PER-ROLE ======================== --}}
<div class="card">
  <div class="card-body">
    <h5 class="mb-3">Aksi</h5>

{{-- === Edit untuk UNIT: boleh jika miliknya sendiri dan (REJECTED/REVISI) atau belum diteruskan ke siapa pun === --}}
@can('update', $document)
  <a class="btn btn-warning" href="{{ route('documents.edit', $document) }}">Edit Data</a>
@endcan

    {{-- LEGAL: forward ke Sekretaris + kembalikan ke Unit --}}
    @if($role==='head_legal' && is_null($document->fwd_to_secretary_at))
      <form method="post" action="{{ route('documents.forward_secretary',$document) }}" class="d-inline">
        @csrf
        <button class="btn btn-primary">Approve &amp; Forward ke Sekretaris</button>
      </form>

      <button class="btn btn-outline-danger" type="button" data-toggle="collapse" data-target="#returnUnitBox">
        Kembalikan ke Unit
      </button>
      <div id="returnUnitBox" class="collapse mt-2">
        <form method="post" action="{{ route('documents.return_unit',$document) }}">
          @csrf
          <div class="form-group">
            <label>Alasan Penolakan</label>
            <textarea name="keterangan" class="form-control" rows="3" required></textarea>
          </div>
          <button class="btn btn-danger">Kirim</button>
        </form>
      </div>
    @endif

    {{-- ======================== SEKRETARIS ======================== --}}
@if(($role ?? auth()->user()->role) === 'secretary')

  {{-- Aksi Sekretaris: forward & kembalikan --}}
  <div class="card mt-3">
    <div class="card-body">
      <h5 class="mb-3">Aksi Sekretaris</h5>

      {{-- 1) Setujui & Teruskan ke Direktur --}}
      @can('forwardToDirector', $document)
        <form method="post" action="{{ route('documents.forward_director', $document) }}" class="d-inline">
          @csrf
          <button class="btn btn-success">
            {{ is_null($document->fwd_to_secretary_at) ? 'Setujui & Teruskan ke Direktur' : 'Teruskan ke Direktur' }}
          </button>
        </form>
      @endcan

      {{-- 2) Kembalikan ke Unit (dengan alasan) --}}
      @can('returnToUnit', $document)
        @php($returnBoxId = 'returnUnitBox-'.$document->id)
        <button class="btn btn-outline-danger" type="button" data-toggle="collapse" data-target="#{{ $returnBoxId }}">
          Kembalikan ke Unit
        </button>

        <div id="{{ $returnBoxId }}" class="collapse mt-2">
          <form method="post" action="{{ route('documents.return_unit', $document) }}">
            @csrf
            <div class="form-group">
              <label>Alasan Penolakan</label>
              <textarea name="keterangan" class="form-control" rows="3" required></textarea>
            </div>
            <button class="btn btn-danger">Kirim</button>
          </form>
        </div>
      @endcan
    </div>
  </div>

  {{-- Finalisasi Sekretaris --}}
  @can('finalize', $document)
    <div class="card mt-3">
      <div class="card-body">
        <h5 class="mb-3">Finalisasi Sekretaris</h5>

        <form method="post" action="{{ route('documents.finalize', $document) }}">
          @csrf
          <div class="form-row">
            <div class="form-group col-md-3">
              <label>Status</label>
              <select name="sec_status" class="form-control" required>
                <option value="PENDING" {{ $document->sec_status==='PENDING'?'selected':'' }}>PENDING</option>
                <option value="DONE"    {{ $document->sec_status==='DONE'?'selected':'' }}>DONE</option>
                <option value="CANCEL"  {{ $document->sec_status==='CANCEL'?'selected':'' }}>CANCEL</option>
              </select>
            </div>

            <div class="form-group col-md-3">
              <label>Waktu Release (untuk DONE)</label>
              <input type="datetime-local" name="released_at" class="form-control"
                     value="{{ $document->released_at ? $document->released_at->format('Y-m-d\TH:i') : '' }}">
            </div>

            <div class="form-group col-md-6">
              <label>Link Lampiran Hasil TTD (untuk DONE)</label>
              <input type="url" name="attachment_signed_url" class="form-control"
                     value="{{ $document->attachment_signed_url }}">
            </div>
          </div>

          <button class="btn btn-info">Simpan</button>
        </form>
      </div>
    </div>
  @endcan

@endif

    {{-- ======================== DIREKTUR: TTD & Keputusan ======================== --}}
@if($role==='director' && $document->fwd_to_director_at)
  <hr>

  <a href="{{ route('documents.sign_form',$document) }}" class="btn btn-success mb-2">Buka Halaman TTD</a>

  {{-- Approve langsung (tanpa keterangan) --}}
  <form class="d-inline mb-2" method="post" action="{{ route('documents.approve', $document) }}">
    @csrf
    <button class="btn btn-primary"
            @if(!$document->director_signature_path) title="Buat tanda tangan dulu" @endif>
      Approve (Set ACCEPTED)
    </button>
  </form>

  {{-- ===== REVISI: butuh keterangan ===== --}}
  <button type="button" class="btn btn-warning mb-2"
          data-toggle="modal" data-target="#reviseModal-{{ $document->id }}">
    Set REVISI
  </button>

  <div class="modal fade" id="reviseModal-{{ $document->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Alasan REVISI</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="post" action="{{ route('documents.revise', $document) }}">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label>Tuliskan catatan revisi</label>
              <textarea name="keterangan" rows="4" class="form-control" required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
            <button class="btn btn-warning">Kirim Revisi</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- ===== REJECTED: butuh keterangan ===== --}}
  <button type="button" class="btn btn-danger mb-2"
          data-toggle="modal" data-target="#rejectModal-{{ $document->id }}">
    Set NO (REJECTED)
  </button>

  <div class="modal fade" id="rejectModal-{{ $document->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Alasan PENOLAKAN</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="post" action="{{ route('documents.reject', $document) }}">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label>Tuliskan alasan penolakan</label>
              <textarea name="keterangan" rows="4" class="form-control" required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
            <button class="btn btn-danger">Tolak Dokumen</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endif

    {{-- SERAHKAN / SEMBUNYIKAN DETIL (visibility) --}}
    @if($role==='head_legal' && $document->status==='ACCEPTED' && $document->needs_stamp)
      @if($document->is_stamped && !$document->delivered_at)
        <form method="post" action="{{ route('documents.deliver',$document) }}" class="d-inline">
          @csrf
          <button class="btn btn-outline-success">Serahkan ke Unit</button>
        </form>
      @endif
      @if(!$document->delivered_at)
        <form method="post" action="{{ route('documents.lock_visibility',$document) }}" class="d-inline">
          @csrf
          <button class="btn btn-outline-secondary">Sembunyikan detail dari Unit</button>
        </form>
      @endif
    @endif

    @if($role==='secretary' && $document->status==='ACCEPTED' && !$document->needs_stamp)
      @if($document->sec_status==='DONE' && !$document->delivered_at)
        <form method="post" action="{{ route('documents.deliver',$document) }}" class="d-inline">
          @csrf
          <button class="btn btn-outline-success">Serahkan ke Unit</button>
        </form>
      @endif
      @if(!$document->delivered_at)
        <form method="post" action="{{ route('documents.lock_visibility',$document) }}" class="d-inline">
          @csrf
          <button class="btn btn-outline-secondary">Sembunyikan detail dari Unit</button>
        </form>
      @endif
    @endif
  </div>
</div>

{{-- ======================== FORM PASCA-ACC (LEGAL) ======================== --}}
@if($role==='head_legal' && $document->status==='ACCEPTED')
  <div class="card mt-3">
    <div class="card-body">
      <h5 class="mb-3">Detail Pasca-ACC (Kepala Legal)</h5>
      <form method="post" action="{{ route('documents.post_acc',$document) }}">
        @csrf
        <div class="form-row">
          <div class="form-group col-md-3">
            <label>Tempat Persetujuan</label>
            <input name="approval_place" class="form-control" required>
          </div>
          <div class="form-group col-md-3">
            <label>Waktu Persetujuan</label>
            <input type="datetime-local" name="approved_at" class="form-control" required>
          </div>
          <div class="form-group col-md-3">
            <label>Jenis TTD</label>
            <select name="ttd_method" class="form-control" required>
              <option value="INTERNAL">INTERNAL</option>
              <option value="EKSTERNAL">EKSTERNAL</option>
            </select>
          </div>
          <div class="form-group col-md-3">
            <label>PIC</label>
            <input name="pic" class="form-control">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-3">
            <label>Stempel RS?</label>
            <select name="is_stamped" class="form-control" required>
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </div>
          <div class="form-group col-md-9">
            <label>QR URL (jika &gt;20 lembar &amp; INTERNAL)</label>
            <input type="url" name="qr_url" class="form-control" placeholder="https://rsindriati.com/...">
          </div>
        </div>

        <button class="btn btn-primary">Simpan Detail</button>
      </form>
    </div>
  </div>
@endif

{{-- ======================== FINALISASI SEKRETARIS ======================== --}}
@if($role==='secretary')
  <div class="card mt-3">
    <div class="card-body">
      <h5 class="mb-3">Finalisasi Sekretaris</h5>
      <form method="post" action="{{ route('documents.finalize',$document) }}">
        @csrf
        <div class="form-row">
          <div class="form-group col-md-3">
            <label>Status</label>
            <select name="sec_status" class="form-control" required>
              <option value="PENDING" {{ $document->sec_status==='PENDING'?'selected':'' }}>PENDING</option>
              <option value="DONE" {{ $document->sec_status==='DONE'?'selected':'' }}>DONE</option>
              <option value="CANCEL" {{ $document->sec_status==='CANCEL'?'selected':'' }}>CANCEL</option>
            </select>
          </div>
          <div class="form-group col-md-3">
            <label>Waktu Release (untuk DONE)</label>
            <input type="datetime-local" name="released_at" class="form-control">
          </div>
          <div class="form-group col-md-6">
            <label>Link Lampiran Hasil TTD (untuk DONE)</label>
            <input type="url" name="attachment_signed_url" class="form-control" value="{{ $document->attachment_signed_url }}">
          </div>
        </div>
        <button class="btn btn-info">Simpan</button>
      </form>
    </div>
  </div>
@endif
@endsection
