@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6 mb-2 mb-md-0">
            <input type="text" id="searchInput" class="form-control form-control-lg shadow-sm rounded-pill" placeholder="Tìm kiếm ghi chú...">
        </div>
        <div class="col-md-6 d-flex justify-content-md-end gap-2">
            <button id="viewToggleBtn" class="btn btn-outline-secondary shadow-sm" onclick="toggleView()">
                <svg id="icon-grid" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-grid-fill" viewBox="0 0 16 16">
                    <path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zm8 0A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5v-3zm-8 8A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5v-3zm8 0A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5v-3z"/>
                </svg>
                <svg id="icon-list" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-list-ul d-none" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zm-3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm0 4a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
                </svg>
            </button>
            
            <a href="{{ route('notes.create') }}" class="btn btn-primary shadow-sm fw-bold d-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/>
                </svg>
                Tạo ghi chú
            </a>
        </div>
    </div>

    <div class="row" id="notesContainer">
        @if(isset($labels) && $labels->count() > 0)
            <div class="col-12 mb-4">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <a href="{{ route('labels.index') }}" class="btn btn-sm btn-link text-primary p-0 me-2" title="Quản lý nhãn">
                        <i class="bi bi-pencil-square"></i> Sửa nhãn
                    </a>

                    <span class="text-muted small fw-bold me-2"><i class="bi bi-funnel-fill"></i> Lọc theo:</span>
                    
                    <a href="{{ route('home') }}" class="btn btn-sm rounded-pill {{ !request('label') ? 'btn-dark shadow-sm' : 'btn-light text-secondary border' }}">
                        Tất cả
                    </a>

                    @foreach($labels as $label)
                        <a href="{{ route('home', ['label' => $label->id]) }}" 
                           class="btn btn-sm rounded-pill {{ request('label') == $label->id ? 'btn-primary shadow-sm' : 'btn-light text-secondary border' }}">
                            {{ $label->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
        
        <div class="col-12 mb-3">
            <h5 class="fw-bold text-muted border-bottom pb-2">Ghi chú của tôi</h5>
        </div>

        @forelse ($myNotes as $note)
            <div class="note-item col-12 col-md-4 mb-4">
                <a href="{{ route('notes.edit', $note->id) }}" class="text-decoration-none text-dark d-block h-100">
                    <div class="card h-100 shadow-sm border-0 rounded-4" style="background-color: {{ Auth::user()->note_color }}; transition: transform 0.2s ease-in-out;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold mb-0 text-truncate">{{ $note->title }}</h5>
                                
                                @if($note->is_pinned)
                                    <span class="text-danger d-flex align-items-center" title="Đã ghim">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pin-angle-fill me-1" viewBox="0 0 16 16">
                                            <path d="M9.828.722a.5.5 0 0 1 .354.146l4.95 4.95a.5.5 0 0 1 0 .707c-.48.48-1.072.588-1.503.588-.177 0-.335-.018-.46-.039l-3.134 3.134a5.927 5.927 0 0 1 .16 1.013c.046.702-.032 1.687-.72 2.375a.5.5 0 0 1-.707 0l-2.829-2.828-3.182 3.182c-.195.195-1.219.902-1.414.707-.195-.195.512-1.22.707-1.414l3.182-3.182-2.828-2.829a.5.5 0 0 1 0-.707c.688-.688 1.673-.767 2.375-.72a5.922 5.922 0 0 1 1.013.16l3.134-3.133a2.772 2.772 0 0 1-.04-.461c0-.43.108-1.022.589-1.503a.5.5 0 0 1 .353-.146z"/>
                                        </svg>
                                        Ghim
                                    </span>
                                @endif
                            </div>
                            
                            @if($note->password)
                                <div class="d-flex align-items-center justify-content-center bg-dark bg-opacity-10 rounded-3 p-3 mb-2" style="min-height: 80px;">
                                    <span class="text-secondary fw-bold d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-lock-fill me-2" viewBox="0 0 16 16">
                                            <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                                        </svg>
                                        Ghi chú đã bị khóa
                                    </span>
                                </div>
                            @else
                                @if($note->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $note->image) }}" class="img-fluid rounded w-100" style="height: 140px; object-fit: cover;" alt="Note Image">
                                    </div>
                                @endif
                                
                                <p class="card-text text-muted mb-2" style="font-size: {{ Auth::user()->font_size == 'small' ? '0.875rem' : (Auth::user()->font_size == 'large' ? '1.25rem' : '1rem') }};">
                                    {{ Str::limit(strip_tags($note->content), 100) }}
                                </p>
                            @endif

                            <div class="mt-auto d-flex flex-wrap gap-1">
                                @foreach($note->labels as $label)
                                    <span class="badge bg-light text-secondary border rounded-pill fw-normal">
                                        {{ $label->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 text-muted small d-flex justify-content-between align-items-center">
                            <span>{{ $note->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center py-5 mt-4">
                <div class="mb-4 text-muted" style="opacity: 0.3;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" fill="currentColor" class="bi bi-journal-text" viewBox="0 0 16 16">
                        <path d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z"/>
                        <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2z"/>
                        <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1z"/>
                    </svg>
                </div>
                <h5 class="text-muted fw-bold">Bạn chưa có ghi chú nào.</h5>
                <p class="text-muted small">Hãy tạo một ghi chú mới để bắt đầu!</p>
            </div>
        @endforelse

        @if(isset($sharedNotes) && $sharedNotes->count() > 0)
            <div class="col-12 mb-3 mt-5">
                <h5 class="fw-bold text-primary border-bottom pb-2 d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-people-fill me-2" viewBox="0 0 16 16">
                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                    </svg>
                    Được chia sẻ với tôi
                </h5>
            </div>

            @foreach ($sharedNotes as $note)
                <div class="note-item col-12 col-md-4 mb-4">
                    <a href="{{ route('notes.edit', $note->id) }}" class="text-decoration-none text-dark d-block h-100">
                        <div class="card h-100 shadow-sm border-0 rounded-4 bg-white" style="transition: transform 0.2s ease-in-out; border-left: 4px solid #0d6efd !important;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title fw-bold mb-0 text-truncate">{{ $note->title }}</h5>
                                </div>
                                
                                @if($note->password)
                                    <div class="d-flex align-items-center justify-content-center bg-dark bg-opacity-10 rounded-3 p-3 mb-2" style="min-height: 80px;">
                                        <span class="text-secondary fw-bold d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-lock-fill me-2" viewBox="0 0 16 16">
                                                <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                                            </svg>
                                            Ghi chú đã bị khóa
                                        </span>
                                    </div>
                                @else
                                    @if($note->image)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $note->image) }}" class="img-fluid rounded w-100" style="height: 140px; object-fit: cover;" alt="Note Image">
                                        </div>
                                    @endif

                                    <p class="card-text text-muted mb-2">
                                        {{ Str::limit(strip_tags($note->content), 100) }}
                                    </p>
                                @endif
                                
                                <div class="mt-auto">
                                    <span class="badge {{ $note->pivot->mode == 'edit' ? 'bg-success' : 'bg-secondary' }} rounded-pill d-inline-flex align-items-center py-1 px-2">
                                        @if($note->pivot->mode == 'edit')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-pencil-fill me-1" viewBox="0 0 16 16">
                                                <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/>
                                            </svg>
                                            Có quyền sửa
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-eye-fill me-1" viewBox="0 0 16 16">
                                                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                                            </svg>
                                            Chỉ xem
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-muted small d-flex justify-content-between align-items-center">
                                <span>Từ: <strong>{{ $note->user->name }}</strong></span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('noteViewMode') || 'grid';
        applyView(savedView);
    });

    function toggleView() {
        const currentView = localStorage.getItem('noteViewMode') || 'grid';
        const newView = currentView === 'grid' ? 'list' : 'grid';
        applyView(newView);
        localStorage.setItem('noteViewMode', newView);
    }

    function applyView(viewMode) {
        const container = document.getElementById('notesContainer');
        const items = container.getElementsByClassName('note-item');
        const iconGrid = document.getElementById('icon-grid');
        const iconList = document.getElementById('icon-list');

        if (viewMode === 'list') {
            for (let item of items) {
                item.classList.remove('col-md-4');
                item.classList.add('col-12');
            }
            iconGrid.classList.add('d-none');
            iconList.classList.remove('d-none');
        } else {
            for (let item of items) {
                item.classList.remove('col-12');
                item.classList.add('col-12', 'col-md-4');
            }
            iconList.classList.add('d-none');
            iconGrid.classList.remove('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('noteViewMode') || 'grid';
        applyView(savedView);

        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                let filter = this.value.toLowerCase();
                let noteItems = document.querySelectorAll('.note-item');

                noteItems.forEach(function(item) {
                    let title = item.querySelector('.card-title').innerText.toLowerCase();
                    let content = item.querySelector('.card-text').innerText.toLowerCase();

                    if (title.includes(filter) || content.includes(filter)) {
                        item.classList.remove('d-none');
                    } else {
                        item.classList.add('d-none');
                    }
                });
            });
        }
    });

    function removeVietnameseTones(str) {
        if (!str) return '';
        return str.normalize('NFD')
                  .replace(/[\u0300-\u036f]/g, '')
                  .replace(/đ/g, 'd').replace(/Đ/g, 'D')
                  .toLowerCase()
                  .trim();
    }

    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            let filter = removeVietnameseTones(this.value);
            let noteItems = document.querySelectorAll('.note-item');

            noteItems.forEach(function(item) {
                let titleEl = item.querySelector('.card-title');
                let contentEl = item.querySelector('.card-text');
                let badgesEl = item.querySelectorAll('.badge'); 
                let title = titleEl ? removeVietnameseTones(titleEl.innerText) : '';
                let content = contentEl ? removeVietnameseTones(contentEl.innerText) : '';
                let labels = '';
                badgesEl.forEach(function(badge) {
                    labels += removeVietnameseTones(badge.innerText) + ' ';
                });
                if (title.includes(filter) || content.includes(filter) || labels.includes(filter)) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    }
</script>
@endsection