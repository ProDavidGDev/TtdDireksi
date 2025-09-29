@extends('layouts.app')
@section('content')
@include('partials.alerts')

<h4 class="mb-3">Manajemen Users</h4>

<form method="get" class="form-inline mb-3">
  <input type="text" class="form-control mr-2" name="s" value="{{ $s }}" placeholder="Cari nama/email">
  <button class="btn btn-outline-secondary">Cari</button>
</form>

<div class="card mb-4"><div class="card-body">
  <h5>Buat User Baru</h5>
  <form method="post" action="{{ route('admin.users.store') }}">@csrf
    <div class="form-row">
      <div class="form-group col-md-3"><label>Nama</label><input name="name" class="form-control" required></div>
      <div class="form-group col-md-3"><label>Email</label><input name="email" type="email" class="form-control" required></div>
      <div class="form-group col-md-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
      <div class="form-group col-md-3"><label>Role</label>
        <select name="role" class="form-control" required>
          @foreach($roles as $r)<option value="{{ $r }}">{{ $r }}</option>@endforeach
        </select>
      </div>
    </div>
    <button class="btn btn-primary">Buat</button>
  </form>
</div></div>

<div class="table-responsive">
<table class="table table-sm table-bordered">
  <thead class="thead-light">
    <tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
  </thead>
  <tbody>
    @foreach($users as $u)
    <tr>
      <td>{{ $u->name }}</td>
      <td>{{ $u->email }}</td>
      <td>{{ $u->role }}</td>
      <td>
        <form method="post" action="{{ route('admin.users.update',$u) }}" class="form-inline">@csrf @method('PUT')
          <input type="text" name="name" value="{{ $u->name }}" class="form-control form-control-sm mr-1" style="min-width:160px">
          <input type="email" name="email" value="{{ $u->email }}" class="form-control form-control-sm mr-1" style="min-width:200px">
          <select name="role" class="form-control form-control-sm mr-1">
            @foreach($roles as $r)<option value="{{ $r }}" {{ $u->role===$r?'selected':'' }}>{{ $r }}</option>@endforeach
          </select>
          <button class="btn btn-sm btn-warning mr-1">Update</button>
        </form>
        <form method="post" action="{{ route('admin.users.reset_password',$u) }}" class="d-inline">@csrf
          <input type="hidden" name="password" value="password">
          <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Reset password ke \"password\"?')">Reset PW</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
</div>

{{ $users->appends(['s'=>$s])->links() }}
@endsection