@extends('layouts.app')

@section('content')
<div class="container mt-4" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-muted mb-0">Quản lý Nhãn dán</h4>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-4">
        <ul class="list-group list-group-flush rounded-4">
            @forelse($labels as $label)
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <form action="{{ route('labels.update', $label->id) }}" method="POST" class="d-flex align-items-center w-100 me-3">
                        @csrf
                        @method('PUT')
                        <i class="bi bi-tag-fill text-secondary me-3"></i>
                        <input type="text" name="name" value="{{ $label->name }}" class="form-control border-0 bg-transparent fw-bold shadow-none px-0" style="outline: none;" onchange="this.form.submit()">
                    </form>

                    <form action="{{ route('labels.destroy', $label->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa nhãn này? Các ghi chú sẽ không bị xóa, chỉ mất nhãn thôi.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-link text-danger p-0 shadow-none">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </form>
                </li>
            @empty
                <li class="list-group-item text-center py-4 text-muted">
                    Bạn chưa tạo nhãn dán nào.
                </li>
            @endforelse
        </ul>
    </div>
    
    <div class="text-center mt-3 text-muted small">
        * Mẹo: Để đổi tên nhãn, bạn chỉ cần bấm vào tên, sửa chữ rồi ấn Enter.
    </div>
</div>
@endsection