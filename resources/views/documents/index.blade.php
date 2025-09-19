@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Dokumen Unit</h1>
        <a href="{{ route('documents.create') }}" class="btn btn-primary">Ajukan Dokumen</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Judul</th>
                            <th>Jenis</th>
                            <th>Jumlah Lembar</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $document)
                            <tr>
                                <td>{{ $document->title }}</td>
                                <td class="text-capitalize">{{ $document->document_type }}</td>
                                <td>{{ $document->page_count }}</td>
                                <td><span class="badge badge-info">{{ $statusLabels[$document->status] ?? $document->status }}</span></td>
                                <td>{{ $document->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    @if (in_array($document->status, ['submitted', 'revision', 'returned_to_unit']))
                                        <a href="{{ route('documents.edit', $document) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Belum ada dokumen yang diajukan.</td>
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
