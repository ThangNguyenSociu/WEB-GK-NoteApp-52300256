@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 400px; width: 100%;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3" style="width: 64px; height: 64px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-lock-fill" viewBox="0 0 16 16">
                    <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                </svg>
            </div>
            <h4 class="fw-bold">Ghi chú đã bị khóa</h4>
            <p class="text-muted small">Vui lòng nhập mật khẩu để xem nội dung.</p>
        </div>

        <form method="POST" action="{{ route('notes.unlock', $note->id) }}">
            @csrf
            <div class="mb-3">
                <input type="password" name="password" class="form-control form-control-lg text-center @error('password') is-invalid @enderror" placeholder="••••••••" autofocus required>
                @error('password')
                    <div class="invalid-feedback text-center fw-bold">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark btn-lg fw-bold rounded-3">Mở khóa</button>
                <a href="{{ route('home') }}" class="btn btn-light text-muted">Quay lại</a>
            </div>
        </form>
    </div>
</div>
@endsection