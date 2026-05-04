@extends('layouts.app')

@section('content')
<style>
    .login-wrapper {
        background-image: url('{{ asset("image/login.png") }}'); 
        background-size: cover;         
        background-position: center;   
        background-repeat: no-repeat;
        min-height: 100vh;             
        display: flex;
        align-items: center;          
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.85); 
        backdrop-filter: blur(10px);        
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
    }
</style>

<div class="login-wrapper w-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="card glass-card rounded-4 p-4 p-sm-5 mt-2">
                    
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-primary mb-1">CHÚC MỪNG ĐẠI LỄ 30/4</h3>
                        <p class="text-muted">Vui lòng đăng nhập để tiếp tục</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success d-flex align-items-center rounded-3 mb-4 shadow-sm" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle-fill flex-shrink-0 me-2" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                            </svg>
                            <div>
                                {{ session('status') }}
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold text-dark">{{ __('Địa chỉ Email') }}</label>
                            <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold text-dark">{{ __('Mật khẩu') }}</label>
                            <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required>
                            @error('password')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-dark" for="remember">Nhớ mật khẩu</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none" href="{{ route('password.request') }}">Quên mật khẩu?</a>
                            @endif
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3">
                                Đăng Nhập
                            </button>
                        </div>
                        
                        <div class="text-center mt-3">
                            <span class="text-dark">Chưa có tài khoản?</span> 
                            <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Đăng ký ngay</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection