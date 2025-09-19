<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi Tanda Tangan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.6.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header text-center">
                        <h5 class="mb-0">Informasi Tanda Tangan Direktur</h5>
                    </div>
                    <div class="card-body text-center">
                        <p><strong>Dokumen:</strong> {{ $document->title }}</p>
                        <p><strong>Ditandatangani Pada:</strong> {{ $meta['signed_at'] ?? '-' }}</p>
                        <p><strong>Oleh:</strong> {{ $meta['signed_by'] ?? 'dr. William Tanoyo, M.Kes.' }}</p>
                        <p><strong>Keperluan:</strong> {{ $meta['purpose'] ?? $document->purpose }}</p>
                        @if ($document->director_signature_path)
                            <div class="mt-3">
                                <img src="{{ Storage::url($document->director_signature_path) }}" alt="Tanda tangan" class="img-fluid">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
