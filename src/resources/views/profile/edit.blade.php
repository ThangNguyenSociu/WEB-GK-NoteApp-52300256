@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0 text-center">
                    <h4 class="fw-bold">Hồ sơ cá nhân</h4>
                </div>

                <div class="card-body p-4 p-md-5">
                    @if (session('success'))
                        <div class="alert alert-success rounded-3 mb-4">
                            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar" class="rounded-circle object-fit-cover border shadow-sm" style="width: 120px; height: 120px;">
                                @else
                                    <div class="rounded-circle bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center text-secondary border shadow-sm" style="width: 120px; height: 120px; font-size: 3rem;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="mt-3">
                                <label for="avatar" class="form-label small fw-bold">Thay đổi ảnh đại diện</label>
                                <input class="form-control form-control-sm w-75 mx-auto" id="avatar" type="file" name="avatar" accept="image/jpeg, image/png, image/jpg">
                                @error('avatar') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <hr class="text-muted opacity-25">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tên hiển thị</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Màu nền ghi chú mặc định</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="color" class="form-control form-control-color" name="note_color" value="{{ old('note_color', Auth::user()->note_color ?? '#ffffff') }}" title="Chọn màu nền">
                                <span class="small text-muted">Màu này sẽ được áp dụng cho các thẻ ghi chú ở trang chủ.</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Cỡ chữ trong ghi chú</label>
                            <select class="form-select" name="font_size">
                                <option value="small" {{ Auth::user()->font_size == 'small' ? 'selected' : '' }}>Nhỏ</option>
                                <option value="medium" {{ Auth::user()->font_size == 'medium' ? 'selected' : '' }}>Vừa (Mặc định)</option>
                                <option value="large" {{ Auth::user()->font_size == 'large' ? 'selected' : '' }}>Lớn</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold">Lưu thay đổi</button>
                            <a href="{{ route('home') }}" class="btn btn-light text-muted">Quay lại trang chủ</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection