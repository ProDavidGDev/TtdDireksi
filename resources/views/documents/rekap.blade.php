@extends('layouts.app')
@section('content')
@include('partials.alerts')
<h4>Rekap Status: Pending / Revisi / Ditolak</h4>
<table class="table table-sm table-bordered">
<thead class="thead-light">
<tr>
<th>Timestamp</th>
<th>NIK</th>
<th>Nama Lengkap</th>
<th>Unit</th>
<th>Jenis Dokumen</th>
<th>Kategori</th>
<th>Dibutuhkan</th>
<th>CITO</th>
<th>Status</th>
<th>Lampiran Hasil TTD</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
@foreach($documents as $d)
<tr>
<td>{{ $d->submitted_at }}</td>
<td>{{ $d->employee_nik }}</td>
<td>{{ $d->employee_name }}</td>
<td>{{ $d->unit_name }}</td>
<td>{{ $d->doc_type }}</td>
<td>{{ $d->doc_category }}</td>
<td>{{ $d->needed_at ? $d->needed_at->format('Y-m-d') : '-' }}</td>
<td>
  @if($d->is_cito)
    <span class="badge badge-danger">CITO</span>
  @else
    <span class="badge badge-secondary">Reguler</span>
  @endif
</td>
<td><span class="badge {{ $d->status_badge_class }}">{{ $d->status }}</span></td>
<td>
@if($d->attachment_signed_url)
<a href="{{ $d->attachment_signed_url }}" target="_blank">Lampiran</a>
@else - @endif
</td>
<td>
  @can('view', $d)
    <a class="btn btn-sm btn-info" href="{{ route('documents.show', $d) }}">Detail</a>
  @endcan
</td>
</tr>
@endforeach
</tbody>
</table>
{{ $documents->links() }}
@endsection
