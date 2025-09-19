@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Riwayat Dokumen</h1>
        <a href="{{ route('documents.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Judul</th>
                            <th>Status Terakhir</th>
                            <th>Diperbarui</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $document)
                            <tr>
                                <td>{{ $document->title }}</td>
                                <td><span class="badge badge-info">{{ $statusLabels[$document->status] ?? $document->status }}</span></td>
                                <td>{{ $document->updated_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $document->feedback_notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">Belum ada riwayat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $documents->links() }}
    </div>
</div>
@endsection
