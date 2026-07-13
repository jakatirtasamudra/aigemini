@extends('layout')
@section('content')
<div class="container mt-4">
    <h3>AI ChatGPT</h3>
    <div class="chat-wrapper" id="chat-box"></div>
    @if(session('answer'))
        <div class="alert alert-success mt-3">
            {!! nl2br(e(session('answer'))) !!}
        </div>
    @endif
    <div class="form-area">
        <form action="{{ route('chatgpt_proses') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Kirim Pertanyaan</label>
                <textarea name="prompt" id="input-text" rows="3" class="form-control" required placeholder="Tulis pertanyaan..."></textarea>
                <div class="invalid-feedback">Pertanyaan wajib diisi.</div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Kirim</button>
        </form>
    </div>
</div>
@endsection