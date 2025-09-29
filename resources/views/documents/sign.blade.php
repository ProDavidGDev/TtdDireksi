@extends('layouts.app')
@section('content')
@include('partials.alerts')

<h4>Tanda Tangan Direktur untuk Dokumen #{{ $document->id }}</h4>

<div class="row">
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-body">
        <p class="mb-2">Gunakan mouse / stylus / jari (HP) untuk menggambar tanda tangan di kanvas:</p>

        <div style="border:1px solid #ccc; position:relative; touch-action:none;">
          <canvas id="sigpad" width="900" height="280" style="width:100%; display:block;"></canvas>
        </div>

        <div class="mt-3">
          <button id="btnClear" class="btn btn-outline-secondary">Clear</button>
          <button id="btnDownload" class="btn btn-outline-info">Download PNG</button>

          <form id="saveForm" class="d-inline" method="post" action="{{ route('documents.sign_store',$document) }}">
            @csrf
            <input type="hidden" name="signature_data" id="signature_data">
            <button type="submit" class="btn btn-primary">Simpan ke Server</button>
          </form>
        </div>
      </div>
    </div>

    @if($document->director_signature_path)
      <div class="alert alert-success">
        Tanda tangan terakhir tersimpan: 
        <a target="_blank" href="{{ asset('storage/'.$document->director_signature_path) }}">Download PNG</a>
      </div>
    @endif
  </div>

  <div class="col-md-4">
    <div class="card"><div class="card-body">
      <h5 class="mb-3">Langkah berikutnya</h5>
      <ol class="mb-3">
        <li>Download PNG tanda tangan.</li>
        <li>Tempelkan pada dokumen sumber (Google Docs/Word).</li>
        <li>Kembali ke halaman detail dan klik <strong>Approve</strong> jika sudah final.</li>
      </ol>
      <a class="btn btn-secondary" href="{{ route('documents.show',$document) }}">Kembali ke Detail</a>
    </div></div>
  </div>
</div>

{{-- Script kanvas (tanpa library, support mouse & touch) --}}
<script>
(function(){
  const canvas = document.getElementById('sigpad');
  const ctx = canvas.getContext('2d');
  ctx.lineWidth = 2;
  ctx.lineCap = 'round';
  let drawing = false, last = null;

  const toPoint = (e) => {
    const rect = canvas.getBoundingClientRect();
    if (e.touches && e.touches.length) {
      return { x: (e.touches[0].clientX - rect.left) * (canvas.width/rect.width),
               y: (e.touches[0].clientY - rect.top ) * (canvas.height/rect.height) };
    } else {
      return { x: (e.clientX - rect.left) * (canvas.width/rect.width),
               y: (e.clientY - rect.top ) * (canvas.height/rect.height) };
    }
  };

  const start = (e) => { drawing = true; last = toPoint(e); e.preventDefault(); };
  const move  = (e) => {
    if(!drawing) return;
    const p = toPoint(e);
    ctx.beginPath();
    ctx.moveTo(last.x, last.y);
    ctx.lineTo(p.x, p.y);
    ctx.stroke();
    last = p;
    e.preventDefault();
  };
  const end = () => { drawing = false; last = null; };

  // mouse
  canvas.addEventListener('mousedown', start);
  canvas.addEventListener('mousemove', move);
  window.addEventListener('mouseup', end);

  // touch
  canvas.addEventListener('touchstart', start, {passive:false});
  canvas.addEventListener('touchmove',  move,  {passive:false});
  canvas.addEventListener('touchend',   end);

  document.getElementById('btnClear').onclick = function(){
    ctx.clearRect(0,0,canvas.width,canvas.height);
  };

  document.getElementById('btnDownload').onclick = function(){
    const url = canvas.toDataURL('image/png');
    const a = document.createElement('a');
    a.href = url; a.download = 'signature.png';
    a.click();
  };

  document.getElementById('saveForm').addEventListener('submit', function(ev){
    document.getElementById('signature_data').value = canvas.toDataURL('image/png');
  });
})();
</script>
@endsection
