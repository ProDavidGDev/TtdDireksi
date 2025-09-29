@extends('layouts.app')

@section('content')
@include('partials.alerts')

<h4 class="mb-3">Triage Sekretaris</h4>

{{-- ===== Antrian (butuh tindakan) ===== --}}
<div class="card mb-4">
  <div class="card-body">
    <h5 class="mb-3">Antrian</h5>
    <div class="table-responsive">
      <table class="table table-sm table-bordered">
        <thead class="thead-light">
          <tr>
            <th>Timestamp</th>
            <th>NIK</th>
            <th>Nama</th>
            <th>Unit</th>
            <th>Jenis</th>
            <th>Lembar</th>
            <th>Status</th>
            <th>Status Sekretaris</th>
            <th>Forward</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($nowQueue as $d)
          <tr>
            <td>{{ $d->submitted_at }}</td>
            <td>{{ $d->employee_nik }}</td>
            <td>{{ $d->employee_name }}</td>
            <td>{{ $d->unit_name }}</td>
            <td>{{ $d->doc_type }}</td>
            <td>{{ $d->doc_pages }}</td>
            <td><span class="badge {{ $d->status_badge_class }}">{{ $d->status }}</span></td>
            <td><span class="badge {{ $d->sec_status_badge_class }}">{{ $d->sec_status ?: 'PENDING' }}</span></td>
            <td>{{ $d->forward_stage }}</td>
            <td>
              <a class="btn btn-sm btn-info" href="{{ route('documents.show', $d) }}">Detail</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="10" class="text-center text-muted">Tidak ada antrian.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    {{ $nowQueue->withQueryString()->links() }}
  </div>
</div>

{{-- ===== Riwayat (sudah diteruskan ke Direktur / selesai) ===== --}}
<div class="card">
  <div class="card-body">
    <h5 class="mb-3">Riwayat</h5>
    <div class="table-responsive">
      <table class="table table-sm table-bordered">
        <thead class="thead-light">
          <tr>
            <th>Timestamp</th>
            <th>NIK</th>
            <th>Nama</th>
            <th>Unit</th>
            <th>Jenis</th>
            <th>Lembar</th>
            <th>Status</th>
            <th>Status Sekretaris</th>
            <th>Forward</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        @forelse($history as $d)
          <tr>
            <td>{{ $d->submitted_at }}</td>
            <td>{{ $d->employee_nik }}</td>
            <td>{{ $d->employee_name }}</td>
            <td>{{ $d->unit_name }}</td>
            <td>{{ $d->doc_type }}</td>
            <td>{{ $d->doc_pages }}</td>
            <td><span class="badge {{ $d->status_badge_class }}">{{ $d->status }}</span></td>
            <td><span class="badge {{ $d->sec_status_badge_class }}">{{ $d->sec_status ?: 'PENDING' }}</span></td>
            <td>{{ $d->forward_stage }}</td>
            <td>
              <a class="btn btn-sm btn-info" href="{{ route('documents.show', $d) }}">Detail</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="10" class="text-center text-muted">Belum ada riwayat.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    {{ $history->withQueryString()->links() }}
  </div>
</div>
@endsection