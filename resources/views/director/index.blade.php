@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h4 mb-4">Dokumen Menunggu Persetujuan</h1>

    <div class="card">
        <div class="card-body p-0">
            <ul class="list-group list-group-flush">
                @forelse ($documents as $document)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $document->title }}</strong>
                            <div class="small text-muted">Unit: {{ $document->unit->name ?? 'Tidak diketahui' }} | Lembar: {{ $document->page_count }}</div>
                        </div>
                        <a href="{{ route('director.show', $document) }}" class="btn btn-sm btn-outline-primary">Periksa</a>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">Tidak ada dokumen yang menunggu.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
