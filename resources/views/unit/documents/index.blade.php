@extends('layouts.app')

@section('content')
@include('partials.alerts')

<div class="d-flex justify-content-between align-items-center mb-2">
  <h4>Dokumen Saya (Unit)</h4>
  <a href="{{ route('unit.documents.create') }}" class="btn btn-primary">Ajukan Dokumen</a>
</div>

<form class="form-inline mb-2" method="get">
  <label class="mr-2">Filter Status</label>
  <select name="status" class="form-control mr-2">
    <option value="">-- Semua --</option>
    @foreach(['PENDING','REVISI','REJECTED','ACCEPTED'] as $st)
      <option value="{{ $st }}" {{ request('status')===$st ? 'selected' : '' }}>{{ $st }}</option>
    @endforeach
  </select>
  <button class="btn btn-secondary">Terapkan</button>
</form>

<div class="table-responsive">
  <table class="table table-sm table-bordered">
    <thead class="thead-light">
      <tr>
        <th>#</th>
        <th>Timestamp</th>
        <th>NIK</th>
        <th>Nama</th>
        <th>Unit</th>
        <th>Jenis</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($documents as $d)
        <tr>
          <td>{{ $d->id }}</td>
          <td>{{ $d->submitted_at }}</td>
          <td>{{ $d->employee_nik ?: '-' }}</td>
          <td>{{ $d->employee_name ?: '-' }}</td>
          <td>{{ $d->unit_name ?: '-' }}</td>
          <td>{{ $d->doc_type }}</td>
          <td>{{ $d->doc_category ?? '-' }}</td>
          <td><span class="badge {{ $d->status_badge_class }}">{{ $d->status }}</span></td>
          <td>
            {{-- Detail hanya jika boleh (policy viewDetail) --}}
            @can('viewDetail', $d)
              <a class="btn btn-sm btn-info" href="{{ route('documents.show', $d) }}">Detail</a>
            @else
              <span class="badge badge-secondary" title="{{ $d->statusMessageForUnit() }}">Terkunci</span>
            @endcan

            {{-- Edit diperbolehkan sebelum diteruskan ke Sekretaris --}}
            @if(is_null($d->fwd_to_secretary_at))
              <a class="btn btn-sm btn-warning" href="{{ route('documents.edit', $d) }}">Edit</a>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="8" class="text-center text-muted">Belum ada data</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $documents->withQueryString()->links() }}
@endsection
