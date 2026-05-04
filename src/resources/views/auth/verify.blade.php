@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center" 
     style="min-height: 100vh; 
            background-image: url('{{ asset('images/background-login.jpg') }}');
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat;">
            
    <div class="card shadow-lg border-0 rounded-4" style="width: 100%; max-width: 500px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
        <div class="card-body p-4 p-md-5 text-center">
            
            <div class="mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 64px; height: 64px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-envelope-check" viewBox="0 0 16 16">
                        <path d="M2 2a2 2 0 0 0-2 2v8.01A2 2 0 0 0 2 14h5.5a.5.5 0 0 0 0-1H2a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3.5a.5.5 0 0 0 1 0V4a2 2 0 0 0-2-2H2zm3.708 6.208L1 11.105V5.383l4.708 2.825zM1 4.217V4a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 .5.5v.217l-7 4.2-7-4.2z"/>
                        <path d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0zm-1.993-1.679a.5.5 0 0 0-.686.172l-1.17 1.95-.547-.547a.5.5 0 0 0-.708.708l.774.773a.75.75 0 0 0 1.174-.144l1.335-2.226a.5.5 0 0 0-.172-.686z"/>
                    </svg>
                </div>
                <h3 class="fw-bold text-dark mb-1">{{ __('Xác thực Email của bạn') }}</h3>
            </div>

            @if (session('resent'))
                <div class="alert alert-success rounded-3 mb-4" role="alert">
                    {{ __('Một liên kết xác thực mới vừa được gửi đến địa chỉ email của bạn.') }}
                </div>
            @endif

            <p class="text-muted mb-4">
                {{ __('Trước khi tiếp tục, vui lòng kiểm tra hộp thư email của bạn để lấy liên kết xác thực tài khoản.') }}
                <br>
                {{ __('Nếu bạn không nhận được email, hãy nhấn vào nút bên dưới để gửi lại.') }}
            </p>

            <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3">
                        {{ __('Gửi lại email xác thực') }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
