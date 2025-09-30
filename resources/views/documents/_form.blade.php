@php($doc = $document ?? null)
@php($showFileUrl = $showFileUrl ?? true)

<div class="form-row">
  <div class="form-group col-md-4">
    <label>NIK Karyawan</label>
    <input type="text" name="employee_nik" class="form-control"
           value="{{ old('employee_nik', $doc->employee_nik ?? '') }}" required>
  </div>
  <div class="form-group col-md-4">
    <label>Nama Lengkap</label>
    <input type="text" name="employee_name" class="form-control"
           value="{{ old('employee_name', $doc->employee_name ?? '') }}" required>
  </div>
  <div class="form-group col-md-4">
    <label>Unit Kerja</label>
    <input type="text" name="unit_name" class="form-control"
           value="{{ old('unit_name', $doc->unit_name ?? '') }}" required>
  </div>
</div>

<div class="form-row">
  <div class="form-group col-md-6 col-lg-3">
    <label>Waktu Pengajuan</label>
    @php($submittedAt = (isset($doc) && $doc->submitted_at)
        ? $doc->submitted_at->timezone(config('app.timezone'))
        : now())
    <input type="text" class="form-control" value="{{ $submittedAt->format('d/m/Y H:i') }} WIB" disabled>
    <small class="form-text text-muted">Terisi otomatis saat pengajuan dikirim.</small>
  </div>
  <div class="form-group col-md-6 col-lg-3">
    <label for="sk_protap_date">Tanggal SK/Protap</label>
    <input type="date" id="sk_protap_date" name="sk_protap_date" class="form-control"
           value="{{ old('sk_protap_date', (isset($doc) && $doc->sk_protap_date) ? $doc->sk_protap_date->format('Y-m-d') : '') }}">
  </div>
  <div class="form-group col-md-6 col-lg-3">
    <label for="needed_at" class="mb-1">
      Tanggal Dokumen
      <span class="d-block small text-muted font-weight-normal">Dibutuhkan / Digunakan</span>
    </label>
    <input type="date" id="needed_at" name="needed_at" class="form-control"
           value="{{ old('needed_at', (isset($doc) && $doc->needed_at) ? $doc->needed_at->format('Y-m-d') : '') }}">
  </div>
  <div class="form-group col-md-6 col-lg-3">
    <label for="doc_pages">Jumlah Lembar</label>
    <input type="number" min="1" id="doc_pages" name="doc_pages" class="form-control"
           value="{{ old('doc_pages', $doc->doc_pages ?? 1) }}" required>
  </div>
</div>

<div class="form-group">
  <label>Keperluan</label>
  <input type="text" name="purpose" class="form-control"
         value="{{ old('purpose', $doc->purpose ?? '') }}" required>
</div>

<div class="form-group">
  <label>Penjelasan Keperluan</label>
  <textarea name="purpose_detail" class="form-control" rows="3">{{ old('purpose_detail', $doc->purpose_detail ?? '') }}</textarea>
</div>

<div class="form-row">
  @if($showFileUrl)
    <div class="form-group col-md-9">
      <label>Link File (Google Drive)</label>
      <input type="url" name="file_url" class="form-control"
             value="{{ old('file_url', $doc->file_url ?? '') }}">
      <small class="form-text text-warning">Pastikan tautan dapat diunduh tanpa meminta akses.</small>
    </div>
  @endif
  @php($stampCol = $showFileUrl ? 'form-group col-md-3' : 'form-group col-md-4 ml-auto')
  <div class="{{ $stampCol }}">
    <label>Perlu Stempel RS?</label>
    @php($ns = old('needs_stamp', $doc->needs_stamp ?? 0))
    <select name="needs_stamp" class="form-control" required>
      <option value="0" {{ $ns==0 ? 'selected' : '' }}>Tidak</option>
      <option value="1" {{ $ns==1 ? 'selected' : '' }}>Ya</option>
    </select>
  </div>
</div>

<div class="form-row">
  <div class="form-group col-md-4">
    <label>Jenis Dokumen</label>
    @php($dt = old('doc_type', $doc->doc_type ?? 'INTERNAL'))
    <select name="doc_type" class="form-control" required>
      <option value="INTERNAL"  {{ $dt==='INTERNAL'  ? 'selected' : '' }}>INTERNAL</option>
      <option value="EKSTERNAL" {{ $dt==='EKSTERNAL' ? 'selected' : '' }}>EKSTERNAL</option>
    </select>
  </div>
</div>
