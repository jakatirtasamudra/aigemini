@extends('layout')
@section('content')
<div class="container mt-4">
    <h3>Chat AI Gemini</h3>
    <div class="chat-wrapper" id="chat-box"></div>
    <div class="form-area">
      <form action="{{ route('ai_proses') }}" method="POST" enctype="multipart/form-data" id="form-send">
          <div class="form-group">
          <label>Kirim Pertanyaan</label>
          <textarea name="prompt" id="input-text" rows="3" class="form-control" required placeholder="Tulis pertanyaan..."></textarea>
          <div class="invalid-feedback">Pertanyaan wajib diisi.</div>
          </div>
          <button type="button" class="btn btn-primary btn-block" id="btn-send">Kirim</button>
      </form>
    </div>
</div>
@endsection