@extends('layouts.app')
@section('content')
@include('partials.alerts')

@if($role==='head_legal')
  <h4 class="mb-3">Triage Kepala Legal</h4>
  <div class="table-responsive">
    <table class="table table-sm table-bordered">
      <thead class="thead-light">
        <tr>
          <th>Waktu</th><th>NIK</th><th>Nama</th><th>Unit</th><th>Jenis</th><th>Lembar</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($docs_initial as $d)
          <tr>
            <td>{{ $d->submitted_at }}</td>
            <td>{{ $d->employee_nik }}</td>
            <td>{{ $d->employee_name }}</td>
            <td>{{ $d->unit_name }}</td>
            <td>{{ $d->doc_type }}</td>
            <td>{{ $d->doc_pages }}</td>
            <td>
              <a class="btn btn-sm btn-info" href="{{ route('documents.show',$d) }}">Detail</a>
              <form method="post" class="d-inline" action="{{ route('documents.forward_secretary',$d) }}">@csrf
                <button class="btn btn-sm btn-primary">Approve & Forward ke Sekretaris</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">Tidak ada antrian.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{ $docs_initial->links() }}
@endif

@if($role==='secretary')
  <h4 class="mb-3">Triage Sekretaris</h4>

  <h6 class="mt-3">Butuh persetujuan awal (belum diforward):</h6>
  <div class="table-responsive">
    <table class="table table-sm table-bordered">
      <thead class="thead-light">
        <tr>
          <th>Waktu</th><th>NIK</th><th>Nama</th><th>Unit</th><th>Jenis</th><th>Lembar</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($docs_initial as $d)
          <tr>
            <td>{{ $d->submitted_at }}</td>
            <td>{{ $d->employee_nik }}</td>
            <td>{{ $d->employee_name }}</td>
            <td>{{ $d->unit_name }}</td>
            <td>{{ $d->doc_type }}</td>
            <td>{{ $d->doc_pages }}</td>
            <td>
              <a class="btn btn-sm btn-info" href="{{ route('documents.show',$d) }}">Detail</a>
              <form method="post" class="d-inline" action="{{ route('documents.forward_director',$d) }}">@csrf
                <button class="btn btn-sm btn-success">Approve & Forward ke Direktur</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">Kosong.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{ $docs_initial->links() }}

  <h6 class="mt-4">Menunggu dikirim ke Direktur (sudah dari Legal):</h6>
  <div class="table-responsive">
    <table class="table table-sm table-bordered">
      <thead class="thead-light">
        <tr>
          <th>Waktu</th><th>NIK</th><th>Nama</th><th>Unit</th><th>Jenis</th><th>Lembar</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($docs_waiting as $d)
          <tr>
            <td>{{ $d->submitted_at }}</td>
            <td>{{ $d->employee_nik }}</td>
            <td>{{ $d->employee_name }}</td>
            <td>{{ $d->unit_name }}</td>
            <td>{{ $d->doc_type }}</td>
            <td>{{ $d->doc_pages }}</td>
            <td>
              <a class="btn btn-sm btn-info" href="{{ route('documents.show',$d) }}">Detail</a>
              <form method="post" class="d-inline" action="{{ route('documents.forward_director',$d) }}">@csrf
                <button class="btn btn-sm btn-success">Forward ke Direktur</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">Kosong.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{ $docs_waiting->links() }}
@endif
@endsection
