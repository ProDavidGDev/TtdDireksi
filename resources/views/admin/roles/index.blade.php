@extends('layouts.app')
@section('content')
@include('partials.alerts')

<h4 class="mb-3">Manajemen Roles</h4>

<div class="card mb-4"><div class="card-body">
  <h5>Tambah Role</h5>
  <form method="post" action="{{ route('admin.roles.store') }}">@csrf
    <div class="form-row">
      <div class="form-group col-md-3">
        <label>Nama (slug)</label>
        <input name="name" class="form-control" placeholder="mis: auditor" required>
      </div>
      <div class="form-group col-md-3">
        <label>Display Name</label>
        <input name="display_name" class="form-control" placeholder="Auditor">
      </div>
      <div class="form-group col-md-6">
        <label>Deskripsi</label>
        <input name="description" class="form-control">
      </div>
    </div>
    <button class="btn btn-primary">Tambah</button>
  </form>
</div></div>

<div class="table-responsive">
<table class="table table-sm table-bordered">
  <thead class="thead-light"><tr><th>Nama</th><th>Display</th><th>Deskripsi</th></tr></thead>
  <tbody>
  @foreach($roles as $r)
    <tr><td>{{ $r->name }}</td><td>{{ $r->display_name }}</td><td>{{ $r->description }}</td></tr>
  @endforeach
  </tbody>
</table>
</div>
@endsection