@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center" 
     style="min-height: 100vh; 
            background-image: url('{{ asset('image/register.png') }}');
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat;">
            
    <div class="mt-5 card shadow-lg border-0 rounded-4" style="width: 100%; max-width: 450px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
        <div class="card-body p-4 p-md-5">
            
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary mb-1">Đăng ký tài khoản</h3>
                <p class="text-muted small">Tham gia Note App ngay hôm nay</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold text-dark">{{ __('Họ và Tên') }}</label>
                    <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Nhập họ và tên">
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold text-dark">{{ __('Địa chỉ Email') }}</label>
                    <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold text-dark">{{ __('Mật khẩu') }}</label>
                    <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Tạo mật khẩu (Ít nhất 8 ký tự)">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password-confirm" class="form-label fw-semibold text-dark">{{ __('Xác nhận Mật khẩu') }}</label>
                    <input id="password-confirm" type="password" class="form-control form-control-lg" name="password_confirmation" required autocomplete="new-password" placeholder="Nhập lại mật khẩu">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3">
                        {{ __('Đăng ký ngay') }}
                    </button>
                </div>
                
                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">Đã có tài khoản? 
                        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Đăng nhập</a>
                    </p>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
