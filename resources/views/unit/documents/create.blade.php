@extends('layouts.app')
@section('content')
@include('partials.alerts')

<div class="row">
  <div class="col-lg-10 col-xl-8 mx-auto">
    <div class="card shadow-sm">
      <div class="card-header bg-white border-0">
        <h4 class="mb-0">Ajukan Dokumen</h4>
        <small class="text-muted">Lengkapi informasi berikut untuk meneruskan dokumen ke proses persetujuan.</small>
      </div>

      <div class="card-body">
        <form method="post" action="{{ route('unit.documents.store') }}" enctype="multipart/form-data" class="needs-validation" novalidate>
          @csrf

          <section class="mb-4">
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Data Dokumen</h5>
            <p class="text-muted">Unit hanya perlu melengkapi informasi dokumen. Identitas karyawan akan ditambahkan oleh Kepala Legal atau Sekretaris Direktur.</p>
            @include('documents._form', ['showFileUrl' => false, 'showIdentity' => false])
          </section>

          @php($sourceMode = old('source_mode', 'upload'))
          <section>
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Sumber Dokumen</h5>

            <div class="form-group">
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_upload" value="upload" {{ $sourceMode === 'upload' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_upload">Upload dari perangkat</label>
              </div>
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_link" value="link" {{ $sourceMode === 'link' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_link">Pakai tautan (Google Drive, dsb.)</label>
              </div>
              <small class="form-text text-muted">Pilih salah satu metode pengiriman dokumen yang paling sesuai.</small>
            </div>

            <div id="link_warning" class="alert alert-warning py-2 px-3 {{ $sourceMode === 'link' ? '' : 'd-none' }}"
                 style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
              <strong>Perhatian!</strong> Pastikan tautan dapat diakses publik dan file dapat diunduh tanpa permintaan izin.
            </div>

            <div class="row">
              <div class="col-md-6" id="box_upload" style="{{ $sourceMode === 'upload' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Upload Dokumen</h6>
                  <p class="small text-muted mb-3">Gunakan opsi ini untuk mengunggah berkas dari perangkat Anda.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">File Dokumen</label>
                    <input type="file" name="file_upload" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text text-muted">Maks 10MB. Format: PDF/DOC/DOCX/JPG/PNG.</small>
                  </div>
                </div>
              </div>
              <div class="col-md-6" id="box_link" style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Kirim Tautan</h6>
                  <p class="small text-muted mb-3">Tempelkan tautan yang dapat diakses publik tanpa perlu permintaan akses.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">Tautan Dokumen</label>
                    <input type="url" name="file_url" class="form-control" placeholder="https://drive.google.com/..." value="{{ old('file_url') }}">
                  </div>
                </div>
              </div>
            </div>
          </section>

          <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-primary px-4">Kirim Pengajuan</button>
          </div>
        </form>
      </div>

          <section class="mb-4">
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Data Dokumen</h5>
            <p class="text-muted">Unit hanya perlu melengkapi informasi dokumen. Identitas karyawan akan ditambahkan oleh Kepala Legal atau Sekretaris Direktur.</p>
            @include('documents._form', ['showFileUrl' => false, 'showIdentity' => false])
          </section>

          @php($sourceMode = old('source_mode', 'upload'))
          <section>
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Sumber Dokumen</h5>

            <div class="form-group">
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_upload" value="upload" {{ $sourceMode === 'upload' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_upload">Upload dari perangkat</label>
              </div>
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_link" value="link" {{ $sourceMode === 'link' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_link">Pakai tautan (Google Drive, dsb.)</label>
              </div>
              <small class="form-text text-muted">Pilih salah satu metode pengiriman dokumen yang paling sesuai.</small>
            </div>

            <div id="link_warning" class="alert alert-warning py-2 px-3 {{ $sourceMode === 'link' ? '' : 'd-none' }}"
                 style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
              <strong>Perhatian!</strong> Pastikan tautan dapat diakses publik dan file dapat diunduh tanpa permintaan izin.
            </div>

            <div class="row">
              <div class="col-md-6" id="box_upload" style="{{ $sourceMode === 'upload' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Upload Dokumen</h6>
                  <p class="small text-muted mb-3">Gunakan opsi ini untuk mengunggah berkas dari perangkat Anda.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">File Dokumen</label>
                    <input type="file" name="file_upload" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text text-muted">Maks 10MB. Format: PDF/DOC/DOCX/JPG/PNG.</small>
                  </div>
                </div>
              </div>
              <div class="col-md-6" id="box_link" style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Kirim Tautan</h6>
                  <p class="small text-muted mb-3">Tempelkan tautan yang dapat diakses publik tanpa perlu permintaan akses.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">Tautan Dokumen</label>
                    <input type="url" name="file_url" class="form-control" placeholder="https://drive.google.com/..." value="{{ old('file_url') }}">
                  </div>
                </div>
              </div>
            </div>
          </section>

          <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-primary px-4">Kirim Pengajuan</button>
          </div>
        </form>
      </div>
          <section class="mb-4">
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Data Dokumen</h5>
            <p class="text-muted">Unit hanya perlu melengkapi informasi dokumen. Identitas karyawan akan ditambahkan oleh Kepala Legal atau Sekretaris Direktur.</p>
            @include('documents._form', ['showFileUrl' => false, 'showIdentity' => false])
          </section>

          @php($sourceMode = old('source_mode', 'upload'))
          <section>
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Sumber Dokumen</h5>

            <div class="form-group">
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_upload" value="upload" {{ $sourceMode === 'upload' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_upload">Upload dari perangkat</label>
              </div>
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_link" value="link" {{ $sourceMode === 'link' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_link">Pakai tautan (Google Drive, dsb.)</label>
              </div>
              <small class="form-text text-muted">Pilih salah satu metode pengiriman dokumen yang paling sesuai.</small>
            </div>

            <div id="link_warning" class="alert alert-warning py-2 px-3 {{ $sourceMode === 'link' ? '' : 'd-none' }}"
                 style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
              <strong>Perhatian!</strong> Pastikan tautan dapat diakses publik dan file dapat diunduh tanpa permintaan izin.
            </div>

            <div class="row">
              <div class="col-md-6" id="box_upload" style="{{ $sourceMode === 'upload' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Upload Dokumen</h6>
                  <p class="small text-muted mb-3">Gunakan opsi ini untuk mengunggah berkas dari perangkat Anda.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">File Dokumen</label>
                    <input type="file" name="file_upload" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text text-muted">Maks 10MB. Format: PDF/DOC/DOCX/JPG/PNG.</small>
                  </div>
                </div>
              </div>
              <div class="col-md-6" id="box_link" style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Kirim Tautan</h6>
                  <p class="small text-muted mb-3">Tempelkan tautan yang dapat diakses publik tanpa perlu permintaan akses.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">Tautan Dokumen</label>
                    <input type="url" name="file_url" class="form-control" placeholder="https://drive.google.com/..." value="{{ old('file_url') }}">
                  </div>
                </div>
              </div>
            </div>
          </section>

          <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-primary px-4">Kirim Pengajuan</button>
          </div>
        </form>
      </div>
          <section class="mb-4">
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Data Dokumen</h5>
            @include('documents._form', ['showFileUrl' => false]) {{-- field umum: NIK, Nama, dst. --}}
          </section>

          @php($sourceMode = old('source_mode', 'upload'))
          <section>
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Sumber Dokumen</h5>

            <div class="form-group">
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_upload" value="upload" {{ $sourceMode === 'upload' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_upload">Upload dari perangkat</label>
              </div>
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_link" value="link" {{ $sourceMode === 'link' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_link">Pakai tautan (Google Drive, dsb.)</label>
              </div>
              <small class="form-text text-muted">Pilih salah satu metode pengiriman dokumen yang paling sesuai.</small>
            </div>

            <div id="link_warning" class="alert alert-warning py-2 px-3 {{ $sourceMode === 'link' ? '' : 'd-none' }}"
                 style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
              <strong>Perhatian!</strong> Pastikan tautan dapat diakses publik dan file dapat diunduh tanpa permintaan izin.
            </div>

            <div class="row">
              <div class="col-md-6" id="box_upload" style="{{ $sourceMode === 'upload' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Upload Dokumen</h6>
                  <p class="small text-muted mb-3">Gunakan opsi ini untuk mengunggah berkas dari perangkat Anda.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">File Dokumen</label>
                    <input type="file" name="file_upload" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text text-muted">Maks 10MB. Format: PDF/DOC/DOCX/JPG/PNG.</small>
                  </div>
                </div>
              </div>
              <div class="col-md-6" id="box_link" style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Kirim Tautan</h6>
                  <p class="small text-muted mb-3">Tempelkan tautan yang dapat diakses publik tanpa perlu permintaan akses.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">Tautan Dokumen</label>
                    <input type="url" name="file_url" class="form-control" placeholder="https://drive.google.com/..." value="{{ old('file_url') }}">
                  </div>
                </div>
              </div>
            </div>
          </section>

          <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-primary px-4">Kirim Pengajuan</button>
          </div>
        </form>
      </div>

          <section class="mb-4">
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Data Dokumen</h5>
            @include('documents._form', ['showFileUrl' => false]) {{-- field umum: NIK, Nama, dst. --}}
          </section>

          @php($sourceMode = old('source_mode', 'upload'))
          <section>
            <h5 class="mb-3 text-uppercase text-muted font-weight-bold">Sumber Dokumen</h5>

            <div class="form-group">
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_upload" value="upload" {{ $sourceMode === 'upload' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_upload">Upload dari perangkat</label>
              </div>
              <div class="custom-control custom-radio custom-control-inline">
                <input class="custom-control-input" type="radio" name="source_mode" id="src_link" value="link" {{ $sourceMode === 'link' ? 'checked' : '' }}>
                <label class="custom-control-label" for="src_link">Pakai tautan (Google Drive, dsb.)</label>
              </div>
              <small class="form-text text-muted">Pilih salah satu metode pengiriman dokumen yang paling sesuai.</small>
            </div>

            <div id="link_warning" class="alert alert-warning py-2 px-3 {{ $sourceMode === 'link' ? '' : 'd-none' }}"
                 style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
              <strong>Perhatian!</strong> Pastikan tautan dapat diakses publik dan file dapat diunduh tanpa permintaan izin.
            </div>

            <div class="row">
              <div class="col-md-6" id="box_upload" style="{{ $sourceMode === 'upload' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Upload Dokumen</h6>
                  <p class="small text-muted mb-3">Gunakan opsi ini untuk mengunggah berkas dari perangkat Anda.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">File Dokumen</label>
                    <input type="file" name="file_upload" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text text-muted">Maks 10MB. Format: PDF/DOC/DOCX/JPG/PNG.</small>
                  </div>
                </div>
              </div>
              <div class="col-md-6" id="box_link" style="{{ $sourceMode === 'link' ? '' : 'display:none' }}">
                <div class="border rounded p-3 h-100">
                  <h6 class="text-uppercase text-muted font-weight-bold">Kirim Tautan</h6>
                  <p class="small text-muted mb-3">Tempelkan tautan yang dapat diakses publik tanpa perlu permintaan akses.</p>
                  <div class="form-group mb-0">
                    <label class="d-block">Tautan Dokumen</label>
                    <input type="url" name="file_url" class="form-control" placeholder="https://drive.google.com/..." value="{{ old('file_url') }}">
                  </div>
                </div>
              </div>
            </div>
          </section>

          <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-primary px-4">Kirim Pengajuan</button>
          </div>
        </form>
      </div>
  @php($sourceMode = old('source_mode', 'upload'))

  <div class="form-group">
    <div class="custom-control custom-radio custom-control-inline">
      <input class="custom-control-input" type="radio" name="source_mode" id="src_upload" value="upload"
             {{ $sourceMode === 'upload' ? 'checked' : '' }}>
      <label class="custom-control-label" for="src_upload">Upload dari perangkat</label>
    </div>
    <div class="custom-control custom-radio custom-control-inline">
      <input class="custom-control-input" type="radio" name="source_mode" id="src_link" value="link"
             {{ $sourceMode === 'link' ? 'checked' : '' }}>
      <label class="custom-control-label" for="src_link">Pakai tautan (Google Drive, dsb.)</label>
    </div>
  </div>

  <div id="link_warning" class="alert alert-warning" style="display:none">
    Pastikan tautan dapat diakses dan diunduh tanpa meminta izin terlebih dahulu.
  </div>

  <div id="box_upload">
    <div class="form-group">
      <label>File Dokumen</label>
      <input type="file" name="file_upload" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
      <small class="form-text text-muted">Maks 10MB. Format: PDF/DOC/DOCX/JPG/PNG.</small>
    </div>
  </div>

  <div id="box_link" style="display:none">
    <div class="form-group">
      <label>Tautan Dokumen</label>
      <input type="url" name="file_url" class="form-control" placeholder="https://drive.google.com/...."
             value="{{ old('file_url') }}">
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var uploadBox = document.getElementById('box_upload');
    var linkBox = document.getElementById('box_link');
    var linkWarning = document.getElementById('link_warning');
    var uploadRadio = document.getElementById('src_upload');
    var linkRadio = document.getElementById('src_link');

    function toggleSource() {
      var checked = document.querySelector('input[name="source_mode"]:checked');
      var mode = checked ? checked.value : 'upload';

      if (uploadBox) uploadBox.style.display = mode === 'upload' ? '' : 'none';
      if (linkBox) linkBox.style.display = mode === 'link' ? '' : 'none';
      if (linkWarning) {
        var showLink = mode === 'link';
        linkWarning.style.display = showLink ? '' : 'none';
        linkWarning.classList.toggle('d-none', !showLink);
      }
    }

    if (uploadRadio) uploadRadio.addEventListener('change', toggleSource);
    if (linkRadio) linkRadio.addEventListener('change', toggleSource);
    toggleSource();
  });
  (function () {
    var sharedLinkInput = document.querySelector('input[name="file_url"]');
    if (sharedLinkInput) {
      var sharedGroup = sharedLinkInput.closest('.form-group');
      if (sharedGroup) {
        sharedGroup.parentNode.removeChild(sharedGroup);
      }
      var stampSelect = document.querySelector('select[name="needs_stamp"]');
      if (stampSelect) {
        var stampGroup = stampSelect.closest('.form-group');
        if (stampGroup && !stampGroup.classList.contains('ml-auto')) {
          stampGroup.classList.add('ml-auto');
        }
      }
    }
  })();

  function toggleSource() {
    var checked = document.querySelector('input[name="source_mode"]:checked');
    var mode = checked ? checked.value : 'upload';
    document.getElementById('box_upload').style.display = (mode === 'upload') ? '' : 'none';
    document.getElementById('box_link').style.display   = (mode === 'link')   ? '' : 'none';
    document.getElementById('link_warning').style.display = (mode === 'link') ? '' : 'none';
  }
  document.getElementById('src_upload').onchange = toggleSource;
  document.getElementById('src_link').onchange   = toggleSource;
  toggleSource();
</script>
@endsection
