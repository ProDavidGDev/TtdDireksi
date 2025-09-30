<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pengajuan TTD Direksi</title>
<!-- Bootstrap 4.6 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
  <a class="navbar-brand" href="{{ route('home') }}">TTD Direksi</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav"
          aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="mainNav">
    <!-- LEFT -->
    <ul class="navbar-nav mr-auto">
      <li class="nav-item"><a class="nav-link" href="{{ route('documents.index') }}">Dokumen</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('documents.rekap') }}">Rekap</a></li>

      @auth
        @if(auth()->user()->role === 'unit')
          <li class="nav-item"><a class="nav-link" href="{{ route('unit.documents.index') }}">Pengajuan Saya</a></li>
        @endif
        @if(auth()->user()->role === 'head_legal')
          <li class="nav-item"><a class="nav-link" href="{{ route('triage.legal') }}">Triage Legal</a></li>
        @endif
        @if(auth()->user()->role === 'secretary')
          <li class="nav-item"><a class="nav-link" href="{{ route('triage.secretary') }}">Triage Sekretaris</a></li>
        @endif

        @if(auth()->user()->role === 'admin')
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="adminMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Admin
            </a>
            <div class="dropdown-menu" aria-labelledby="adminMenu">
              <a class="dropdown-item" href="{{ route('admin.users.index') }}">Users</a>
              <a class="dropdown-item" href="{{ route('admin.roles.index') }}">Roles</a>
            </div>
          </li>
        @endif
      @endauth
    </ul>

    <!-- RIGHT -->
    <ul class="navbar-nav">
      @guest
        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
      @else
        <li class="nav-item">
          <span class="navbar-text mr-2">
            {{ auth()->user()->name }} ({{ auth()->user()->role }})
          </span>
        </li>
        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}" class="mb-0">@csrf
            <button class="btn btn-sm btn-outline-light">Logout</button>
          </form>
        </li>
      @endguest
    </ul>
  </div>
</nav>
<div class="container"> @yield('content') </div>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>