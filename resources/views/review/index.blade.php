@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h4 mb-4">Dashboard {{ ucfirst(Auth::user()->role) }}</h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Menunggu Diambil</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($available as $document)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $document->title }}</strong>
                                    <div class="small text-muted">Unit: {{ $document->unit->name ?? 'Tidak diketahui' }}</div>
                                </div>
                                <form action="{{ route('review.claim', $document) }}" method="post">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">Ambil Dokumen</button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">Tidak ada dokumen baru.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Sedang Saya Proses</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($myDocuments as $document)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $document->title }}</strong>
                                    <div class="small text-muted">Status: {{ $statusLabels[$document->status] ?? $document->status }}</div>
                                </div>
                                <a href="{{ route('review.show', $document) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">Tidak ada dokumen aktif.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @if (Auth::user()->role === 'legal')
        <div class="card">
            <div class="card-header">Menunggu Penentuan Stempel</div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse ($awaitingStamp as $document)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $document->title }}</strong>
                                <div class="small">Keperluan: {{ $document->purpose }}</div>
                            </div>
                            <a href="{{ route('review.show', $document) }}" class="btn btn-sm btn-outline-primary">Proses</a>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted">Tidak ada dokumen.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    @endif
</div>
@endsection
