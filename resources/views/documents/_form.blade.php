@php($doc = $document ?? null)
@php($showFileUrl = $showFileUrl ?? true)
@php($showIdentity = $showIdentity ?? true)

@if($showIdentity)
  <div class="form-row">
    <div class="form-group col-md-4">
      <label>NIK Karyawan</label>
      <input type="text" name="employee_nik" class="form-control"
             value="{{ old('employee_nik', $doc->employee_nik ?? '') }}">
    </div>
    <div class="form-group col-md-4">
      <label>Nama Lengkap</label>
      <input type="text" name="employee_name" class="form-control"
             value="{{ old('employee_name', $doc->employee_name ?? '') }}">
    </div>
    <div class="form-group col-md-4">
      <label>Unit Kerja</label>
      <input type="text" name="unit_name" class="form-control"
             value="{{ old('unit_name', $doc->unit_name ?? '') }}">
    </div>
  </div>

@if($showIdentity)
  <div class="form-row">
    <div class="form-group col-md-4">
      <label>NIK Karyawan</label>
      <input type="text" name="employee_nik" class="form-control"
             value="{{ old('employee_nik', $doc->employee_nik ?? '') }}">
    </div>
    <div class="form-group col-md-4">
      <label>Nama Lengkap</label>
      <input type="text" name="employee_name" class="form-control"
             value="{{ old('employee_name', $doc->employee_name ?? '') }}">
    </div>
    <div class="form-group col-md-4">
      <label>Unit Kerja</label>
      <input type="text" name="unit_name" class="form-control"
             value="{{ old('unit_name', $doc->unit_name ?? '') }}">
    </div>
  </div>
@endif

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
    <small class="form-text text-muted">CITO aktif otomatis bila kurang dari 2 hari dari hari ini.</small>
  </div>
  <div class="form-group col-md-6 col-lg-3">
    <label for="doc_pages">Jumlah Lembar</label>
    <input type="number" min="1" id="doc_pages" name="doc_pages" class="form-control"
@if($showIdentity)
  <div class="form-row">
    <div class="form-group col-md-4">
      <label>NIK Karyawan</label>
      <input type="text" name="employee_nik" class="form-control"
             value="{{ old('employee_nik', $doc->employee_nik ?? '') }}">
    </div>
    <div class="form-group col-md-4">
      <label>Nama Lengkap</label>
      <input type="text" name="employee_name" class="form-control"
             value="{{ old('employee_name', $doc->employee_name ?? '') }}">
    </div>
    <div class="form-group col-md-4">
      <label>Unit Kerja</label>
      <input type="text" name="unit_name" class="form-control"
             value="{{ old('unit_name', $doc->unit_name ?? '') }}">
    </div>
  </div>
@endif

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
    <small class="form-text text-muted">CITO aktif otomatis bila kurang dari 2 hari dari hari ini.</small>
  </div>
  <div class="form-group col-md-6 col-lg-3">
    <label for="doc_pages">Jumlah Lembar</label>
    <input type="number" min="1" id="doc_pages" name="doc_pages" class="form-control"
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
    <small class="form-text text-muted">CITO aktif otomatis bila kurang dari 2 hari dari hari ini.</small>
  </div>
  <div class="form-group col-md-6 col-lg-3">
    <label for="doc_pages">Jumlah Lembar</label>
    <input type="number" min="1" id="doc_pages" name="doc_pages" class="form-control"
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
    <label for="submitted_at">Waktu Pengajuan</label>
    <input type="datetime-local" id="submitted_at" name="submitted_at" class="form-control"
           value="{{ old('submitted_at', (isset($doc) && $doc->submitted_at) ? $doc->submitted_at->format('Y-m-d\\TH:i') : now()->format('Y-m-d\\TH:i')) }}"
           required>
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
  <div class="form-group col-md-3">
    <label>Waktu Pengajuan</label>
    <input type="datetime-local" name="submitted_at" class="form-control"
           value="{{ old('submitted_at', (isset($doc) && $doc->submitted_at) ? $doc->submitted_at->format('Y-m-d\\TH:i') : now()->format('Y-m-d\\TH:i')) }}"
           required>
  </div>
  <div class="form-group col-md-3">
    <label>Tanggal SK/Protap</label>
    <input type="date" name="sk_protap_date" class="form-control"
           value="{{ old('sk_protap_date', (isset($doc) && $doc->sk_protap_date) ? $doc->sk_protap_date->format('Y-m-d') : '') }}">
  </div>
  <div class="form-group col-md-3">
    <label>Tanggal Dokumen Dibutuhkan/Digunakan</label>
    <input type="date" name="needed_at" class="form-control"
           value="{{ old('needed_at', (isset($doc) && $doc->needed_at) ? $doc->needed_at->format('Y-m-d') : '') }}" required>
    <small class="form-text text-muted">CITO aktif otomatis bila tanggal kurang dari 2 hari dari hari ini.</small>
  </div>
  <div class="form-group col-md-3">
    <label>Jumlah Lembar</label>
    <input type="number" min="1" name="doc_pages" class="form-control"
           value="{{ old('doc_pages', $doc->doc_pages ?? 1) }}" required>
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
  <div class="form-group col-md-4">
    <label>Kategori Dokumen</label>
    @php($dc = old('doc_category', $doc->doc_category ?? 'SPO'))
    <select name="doc_category" class="form-control" required>
      <option value="SPO"  {{ $dc==='SPO'  ? 'selected' : '' }}>SPO</option>
      <option value="MEMO" {{ $dc==='MEMO' ? 'selected' : '' }}>Memo</option>
    </select>
  </div>
  <div class="form-group col-md-4 d-flex flex-column">
    <label>Status CITO</label>
    @php($isCitoPreview = old('needed_at') ? \App\Models\Document::shouldMarkAsCito(old('needed_at')) : ($doc->is_cito ?? false))
    <div>
      @if($isCitoPreview)
        <span class="badge badge-danger">CITO</span>
      @else
        <span class="badge badge-secondary">Reguler</span>
      @endif
    </div>
    <small class="form-text text-muted">Status dihitung otomatis dari tanggal kebutuhan.</small>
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
    <div class="form-group col-md-7">
    <div class="form-group col-md-9">
      <label>Link File (Google Drive)</label>
      <input type="url" name="file_url" class="form-control"
             value="{{ old('file_url', $doc->file_url ?? '') }}">
      <small class="form-text text-warning">Pastikan tautan dapat diunduh tanpa meminta akses.</small>
    </div>
  @endif
  <div class="form-group {{ $showFileUrl ? 'col-md-5' : 'col-md-4 ml-auto' }}">
    <label>Jenis Dokumen</label>
    @php($dt = old('doc_type', $doc->doc_type ?? 'INTERNAL'))
    <select name="doc_type" class="form-control" required>
      <option value="INTERNAL"  {{ $dt==='INTERNAL'  ? 'selected' : '' }}>Internal</option>
      <option value="EKSTERNAL" {{ $dt==='EKSTERNAL' ? 'selected' : '' }}>Eksternal</option>
    </select>
  </div>
</div>

<div class="form-row">
  <div class="form-group col-md-4">
    <label>Kategori</label>
    @php($dc = old('doc_category', $doc->doc_category ?? 'SPO'))
    <select name="doc_category" class="form-control" required>
      <option value="SPO"  {{ $dc==='SPO'  ? 'selected' : '' }}>SPO</option>
      <option value="MEMO" {{ $dc==='MEMO' ? 'selected' : '' }}>Memo</option>
    </select>
    <small class="form-text text-muted">Kategori menentukan kebutuhan stempel otomatis.</small>
  </div>
  <div class="form-group col-md-4">
    <label>Status Stempel</label>
    <input type="text" class="form-control" data-stamp-indicator value="{{ ($doc->needs_stamp ?? \App\Models\Document::needsStampFor($dc ?? 'SPO')) ? 'Perlu stempel RS' : 'Tidak perlu stempel' }}" readonly>
  </div>
  <div class="form-group col-md-4">
    <label>Status CITO</label>
    @php($cito = old('needed_at', (isset($doc) && $doc->needed_at) ? $doc->needed_at->format('Y-m-d') : null))
    <input type="text" class="form-control" data-cito-indicator value="{{ \App\Models\Document::isCitoRequired($cito) ? 'CITO' : 'Normal' }}" readonly>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var categorySelect = document.querySelector('select[name="doc_category"]');
  var stampField = document.querySelector('[data-stamp-indicator]');
  var neededInput = document.querySelector('input[name="needed_at"]');
  var citoField = document.querySelector('[data-cito-indicator]');

  function refreshStamp() {
    if (!categorySelect || !stampField) return;
    var value = (categorySelect.value || '').toUpperCase();
    stampField.value = value === 'SPO' ? 'Perlu stempel RS' : 'Tidak perlu stempel';
  }

  function refreshCito() {
    if (!neededInput || !citoField) return;
    if (!neededInput.value) {
      citoField.value = 'Normal';
      return;
    }

    var target = new Date(neededInput.value + 'T00:00:00');
    var now = new Date();
    var diff = (target - now) / (1000 * 60 * 60 * 24);
    citoField.value = diff < 2 ? 'CITO' : 'Normal';
  }

  if (categorySelect) {
    categorySelect.addEventListener('change', refreshStamp);
    refreshStamp();
  }

  if (neededInput) {
    neededInput.addEventListener('change', refreshCito);
    refreshCito();
  }
});
</script>
    </select>
  </div>
</div>

<div class="form-row">
  <div class="form-group col-md-4">
    <label>Kategori</label>
    @php($dc = old('doc_category', $doc->doc_category ?? 'SPO'))
    <select name="doc_category" class="form-control" required>
      <option value="SPO"  {{ $dc==='SPO'  ? 'selected' : '' }}>SPO</option>
      <option value="MEMO" {{ $dc==='MEMO' ? 'selected' : '' }}>Memo</option>
    </select>
    <small class="form-text text-muted">Kategori menentukan kebutuhan stempel otomatis.</small>
  </div>
  <div class="form-group col-md-4">
    <label>Status Stempel</label>
    <input type="text" class="form-control" data-stamp-indicator value="{{ ($doc->needs_stamp ?? \App\Models\Document::needsStampFor($dc ?? 'SPO')) ? 'Perlu stempel RS' : 'Tidak perlu stempel' }}" readonly>
  </div>
  <div class="form-group col-md-4">
    <label>Status CITO</label>
    @php($cito = old('needed_at', (isset($doc) && $doc->needed_at) ? $doc->needed_at->format('Y-m-d') : null))
    <input type="text" class="form-control" data-cito-indicator value="{{ \App\Models\Document::isCitoRequired($cito) ? 'CITO' : 'Normal' }}" readonly>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var categorySelect = document.querySelector('select[name="doc_category"]');
  var stampField = document.querySelector('[data-stamp-indicator]');
  var neededInput = document.querySelector('input[name="needed_at"]');
  var citoField = document.querySelector('[data-cito-indicator]');

  function refreshStamp() {
    if (!categorySelect || !stampField) return;
    var value = (categorySelect.value || '').toUpperCase();
    stampField.value = value === 'SPO' ? 'Perlu stempel RS' : 'Tidak perlu stempel';
  }

  function refreshCito() {
    if (!neededInput || !citoField) return;
    if (!neededInput.value) {
      citoField.value = 'Normal';
      return;
    }

    var target = new Date(neededInput.value + 'T00:00:00');
    var now = new Date();
    var diff = (target - now) / (1000 * 60 * 60 * 24);
    citoField.value = diff < 2 ? 'CITO' : 'Normal';
  }

  if (categorySelect) {
    categorySelect.addEventListener('change', refreshStamp);
    refreshStamp();
  }

  if (neededInput) {
    neededInput.addEventListener('change', refreshCito);
    refreshCito();
  }
});
</script>
    </select>
  </div>
</div>

<div class="form-row">
  <div class="form-group col-md-4">
    <label>Kategori</label>
    @php($dc = old('doc_category', $doc->doc_category ?? 'SPO'))
    <select name="doc_category" class="form-control" required>
      <option value="SPO"  {{ $dc==='SPO'  ? 'selected' : '' }}>SPO</option>
      <option value="MEMO" {{ $dc==='MEMO' ? 'selected' : '' }}>Memo</option>
    </select>
    <small class="form-text text-muted">Kategori menentukan kebutuhan stempel otomatis.</small>
  </div>
  <div class="form-group col-md-4">
    <label>Status Stempel</label>
    <input type="text" class="form-control" data-stamp-indicator value="{{ ($doc->needs_stamp ?? \App\Models\Document::needsStampFor($dc ?? 'SPO')) ? 'Perlu stempel RS' : 'Tidak perlu stempel' }}" readonly>
  </div>
  <div class="form-group col-md-4">
    <label>Status CITO</label>
    @php($cito = old('needed_at', (isset($doc) && $doc->needed_at) ? $doc->needed_at->format('Y-m-d') : null))
    <input type="text" class="form-control" data-cito-indicator value="{{ \App\Models\Document::isCitoRequired($cito) ? 'CITO' : 'Normal' }}" readonly>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var categorySelect = document.querySelector('select[name="doc_category"]');
  var stampField = document.querySelector('[data-stamp-indicator]');
  var neededInput = document.querySelector('input[name="needed_at"]');
  var citoField = document.querySelector('[data-cito-indicator]');

  function refreshStamp() {
    if (!categorySelect || !stampField) return;
    var value = (categorySelect.value || '').toUpperCase();
    stampField.value = value === 'SPO' ? 'Perlu stempel RS' : 'Tidak perlu stempel';
  }

  function refreshCito() {
    if (!neededInput || !citoField) return;
    if (!neededInput.value) {
      citoField.value = 'Normal';
      return;
    }

    var target = new Date(neededInput.value + 'T00:00:00');
    var now = new Date();
    var diff = (target - now) / (1000 * 60 * 60 * 24);
    citoField.value = diff < 2 ? 'CITO' : 'Normal';
  }

  if (categorySelect) {
    categorySelect.addEventListener('change', refreshStamp);
    refreshStamp();
  }

  if (neededInput) {
    neededInput.addEventListener('change', refreshCito);
    refreshCito();
  }
});
</script>
  @php($stampCol = $showFileUrl ? 'form-group col-md-3' : 'form-group col-md-4 ml-auto')
  <div class="{{ $stampCol }}">
  <div class="form-group col-md-9">
    <label>Link File (Google Drive)</label>
    <input type="url" name="file_url" class="form-control"
           value="{{ old('file_url', $doc->file_url ?? '') }}">
    <small class="form-text text-warning">Pastikan tautan dapat diunduh tanpa meminta akses.</small>
  </div>
  <div class="form-group col-md-3">
    <label>Perlu Stempel RS?</label>
    @php($ns = old('needs_stamp', $doc->needs_stamp ?? 0))
    <select name="needs_stamp" class="form-control" required>
      <option value="0" {{ $ns==0 ? 'selected' : '' }}>Tidak</option>
      <option value="1" {{ $ns==1 ? 'selected' : '' }}>Ya</option>
    </select>
  </div>
</div>
