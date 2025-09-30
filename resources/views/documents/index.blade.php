@extends('layouts.app')
@section('content')
@include('partials.alerts')

@php($role = auth()->user()->role ?? '-')
<h4 class="mb-3">Daftar Dokumen <small class="text-muted">({{ strtoupper($role) }})</small></h4>

<div class="table-responsive">
  <table class="table table-sm table-bordered">
    <thead class="thead-light">
      <tr>
        <th>Timestamp</th>
        <th>NIK</th>
        <th>Nama</th>
        <th>Unit</th>
        <th>Jenis</th>
        <th>Kategori</th>
        <th>Dibutuhkan</th>
        <th>CITO</th>
        <th>Lembar</th>
        <th>Status</th>
        <th>Status Sekretaris</th>
        <th>Forward</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($documents as $d)
        <tr>
          <td>{{ $d->submitted_at }}</td>
          <td>{{ $d->employee_nik }}</td>
          <td>{{ $d->employee_name }}</td>
          <td>{{ $d->unit_name }}</td>
          <td>{{ $d->doc_type }}</td>
          <td>{{ $d->doc_category ?? '-' }}</td>
          <td>{{ $d->doc_category }}</td>
          <td>{{ $d->needed_at ? $d->needed_at->format('Y-m-d') : '-' }}</td>
          <td>
            @if($d->is_cito)
              <span class="badge badge-danger">CITO</span>
            @else
              <span class="badge badge-secondary">Reguler</span>
            @endif
          </td>
          <td>{{ $d->doc_pages }}</td>
          <td><span class="badge {{ $d->status_badge_class }}">{{ $d->status }}</span></td>
          <td>
            @if(isset($d->sec_status))
              <span class="badge {{ $d->sec_status_badge_class }}">{{ $d->sec_status }}</span>
            @else -
            @endif
          </td>
          <td>
  @if($d->fwd_to_director_at)
    Ke Direktur
  @elseif($d->fwd_to_secretary_at)
    Ke Sekretaris
  @else
    Belum Diteruskan
  @endif
</td>
          <td>
  @can('view', $d)
    <a class="btn btn-sm btn-info" href="{{ route('documents.show',$d) }}">Detail</a>
  @else
    <span class="text-muted">—</span>
  @endcan

  {{-- (opsional) tombol TTD tetap untuk direktur, jika sudah diforward --}}
  @if(($role ?? (auth()->user()->role ?? '-')) === 'director' && $d->fwd_to_director_at)
    <a class="btn btn-sm btn-success" href="{{ route('documents.sign_form',$d) }}">TTD</a>
  @endif
</td>
        </tr>
      @empty
        <tr><td colspan="13" class="text-center text-muted">Belum ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $documents->links() }}
@endsection
