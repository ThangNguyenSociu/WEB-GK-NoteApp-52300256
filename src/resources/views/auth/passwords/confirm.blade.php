@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center" 
     style="min-height: 100vh; 
            background-image: url('{{ asset('image/login.png') }}');
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat;">
            
    <div class="card shadow-lg border-0 rounded-4" style="width: 100%; max-width: 450px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px);">
        <div class="card-body p-4 p-md-5 text-center">
            
            <div class="mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle mb-3" style="width: 70px; height: 70px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-shield-lock" viewBox="0 0 16 16">
                        <path d="M5.338 1.59a.5.5 0 0 1 .438.049C6.238 1.966 7.41 2.5 8.5 2.5c1.09 0 2.262-.534 2.724-.861a.5.5 0 0 1 .715.118l1.3 2.1c.11.176.155.385.127.592l-.5 3.5a1 1 0 0 1-.991.859H4.129a1 1 0 0 1-.991-.86l-.5-3.5a1 1 0 0 1 .127-.591l1.3-2.1a.5.5 0 0 1 .473-.208zM5 4.072v3.11c0 .13.106.236.236.236h5.528a.236.236 0 0 0 .236-.236V4.072L8.5 5.56 5 4.072z"/>
                        <path d="M8 10a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                    </svg>
                </div>
                <h3 class="fw-bold text-dark mb-1">Xác nhận bảo mật</h3>
                <p class="text-muted small">Đây là khu vực nhạy cảm. Vui lòng nhập mật khẩu của bạn để tiếp tục.</p>
            </div>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="mb-4 text-start">
                    <label for="password" class="form-label fw-semibold text-dark">{{ __('Mật khẩu hiện tại') }}</label>
                    <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                    
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="d-grid gap-2 mb-3">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3">
                        {{ __('Tiếp tục truy cập') }}
                    </button>
                </div>

                @if (Route::has('password.request'))
                    <a class="btn btn-link text-decoration-none small" href="{{ route('password.request') }}">
                        {{ __('Bạn quên mật khẩu?') }}
                    </a>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection