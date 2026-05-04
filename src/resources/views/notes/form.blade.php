@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex gap-2">
                    <a href="{{ route('home') }}" class="btn btn-light shadow-sm text-muted">
                        <i class="bi bi-arrow-left fs-5"></i>
                    </a>

                    @if(isset($note) && (!isset($isGuest) || !$isGuest))
                        <button id="pin-btn" class="btn {{ $note->is_pinned ? 'btn-danger' : 'btn-outline-danger' }} shadow-sm d-flex align-items-center gap-1" onclick="togglePin()">
                            <span id="pin-icon">
                                @if($note->is_pinned)
                                    <i class="bi bi-pin-fill"></i> Đã ghim
                                @else
                                    <i class="bi bi-pin-angle"></i> Ghim
                                @endif
                            </span>
                        </button>
                        
                        <button id="lock-btn" class="btn {{ $note->password ? 'btn-dark' : 'btn-outline-dark' }} shadow-sm d-flex align-items-center gap-1" onclick="togglePassword()">
                            <span id="lock-icon">
                                @if($note->password)
                                    <i class="bi bi-lock-fill"></i> Đã khóa
                                @else
                                    <i class="bi bi-unlock"></i> Khóa
                                @endif
                            </span>
                        </button>

                        <button type="button" class="btn btn-outline-primary shadow-sm d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#shareModal">
                            <i class="bi bi-share"></i> Chia sẻ
                        </button>

                        <form action="{{ route('notes.destroy', $note->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-secondary shadow-sm d-flex align-items-center gap-1">
                                <i class="bi bi-trash3"></i> Xóa
                            </button>
                        </form>
                    @elseif(isset($isGuest) && $isGuest)
                        <span class="badge bg-info text-dark shadow-sm px-3 py-2 d-inline-flex align-items-center gap-1">
                            @if(isset($readonly) && $readonly)
                                <i class="bi bi-eye"></i> Chế độ chỉ xem
                            @else
                                <i class="bi bi-pencil-square"></i> Chế độ cộng tác
                            @endif
                        </span>
                    @endif

                </div>
                <span id="save-status" class="text-muted small fw-bold d-flex align-items-center gap-1">
                    <i class="bi bi-check-circle-fill text-success"></i> Sẵn sàng
                </span>
            </div>

            <div class="card shadow-sm border-0 rounded-4" style="background-color: {{ Auth::user()->note_color }}; min-height: 70vh;">
                <div class="card-body p-4 p-md-5 d-flex flex-column gap-3">

                    <input type="text" id="note-title" class="form-control border-0 bg-transparent fw-bold fs-3 px-0 shadow-none" 
                        placeholder="Tiêu đề ghi chú" 
                        value="{{ isset($note) ? $note->title : '' }}" 
                        {{ isset($readonly) && $readonly ? 'readonly' : 'autofocus' }}>
                    
                    <textarea id="note-content" class="form-control border-0 bg-transparent px-0 shadow-none flex-grow-1" 
                        style="resize: none; font-size: {{ Auth::user()->font_size == 'small' ? '0.875rem' : (Auth::user()->font_size == 'large' ? '1.25rem' : '1rem') }};" 
                        placeholder="Nội dung ghi chú..." 
                        {{ isset($readonly) && $readonly ? 'readonly' : '' }}>{{ isset($note) ? $note->content : '' }}
                    </textarea>

                    @if(!isset($isGuest) || !$isGuest)
                        <div class="mt-4 pt-4 border-top border-secondary border-opacity-25">
                            <h6 class="fw-bold text-muted mb-3 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-tags-fill" viewBox="0 0 16 16">
                                    <path d="M2 2a1 1 0 0 1 1-1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 2 6.586V2zm3.5 4a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/>
                                    <path d="M1.293 7.793A1 1 0 0 1 1 7.086V2a1 1 0 0 0-1 1v4.586a1 1 0 0 0 .293.707l7 7a1 1 0 0 0 1.414 0l.043-.043-7.457-7.457z"/>
                                </svg>
                                Nhãn dán của bạn
                            </h6>
                            
                            <div id="labels-container" class="d-flex flex-wrap gap-2 mb-3">
                                @foreach($labels as $label)
                                    <button type="button" 
                                            class="btn btn-sm rounded-pill fw-semibold shadow-sm {{ isset($note) && $note->labels->contains($label->id) ? 'btn-primary' : 'btn-light text-secondary border' }}" 
                                            onclick="toggleLabel({{ $label->id }}, this)">
                                        {{ $label->name }}
                                    </button>
                                @endforeach
                            </div>
                            
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <input type="text" id="new-label-name" class="form-control bg-transparent border-secondary border-opacity-50" placeholder="Tên nhãn mới...">
                                <button class="btn btn-secondary" type="button" onclick="createLabel()">+ Tạo nhãn</button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let noteId = "{{ isset($note) ? $note->id : '' }}";
    let saveTimeout = null;
    let csrfToken = '';
    let localDB;

    document.addEventListener('DOMContentLoaded', function() {
        csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const titleInput = document.getElementById('note-title');
        const contentInput = document.getElementById('note-content');
        const statusText = document.getElementById('save-status');

        const request = indexedDB.open("NoteAppLocalDB", 1);
        request.onupgradeneeded = function(event) {
            localDB = event.target.result;
            if (!localDB.objectStoreNames.contains('offline_notes')) {
                localDB.createObjectStore('offline_notes', { keyPath: 'local_id', autoIncrement: true });
            }
        };
        request.onsuccess = function(event) {
            localDB = event.target.result;
            if (navigator.onLine) syncOfflineNotes(); 
        };

        function triggerAutoSave() {
            statusText.innerHTML = '<span class="text-warning">●</span> Đang lưu...';
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(saveNote, 1000); 
        }

        @if(!isset($readonly) || !$readonly)
            titleInput.addEventListener('input', triggerAutoSave);
            contentInput.addEventListener('input', triggerAutoSave);
        @endif

        async function saveNote() {
            const data = {
                title: titleInput.value,
                content: contentInput.value,
                noteId: noteId
            };

            if (navigator.onLine) {
                try {
                    let url = noteId ? `/notes/${noteId}` : '/notes';
                    let method = noteId ? 'PUT' : 'POST';

                    let syncData = { title: data.title, content: data.content };
                    if (method === 'PUT') syncData._method = 'PUT';

                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(syncData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        const now = new Date();
                        statusText.innerHTML = `<span class="text-success">●</span> Đã lưu lúc ${now.getHours()}:${now.getMinutes().toString().padStart(2, '0')}`;
                        
                        if (!noteId && result.id) {
                            noteId = result.id;
                            window.history.pushState({}, '', `/notes/${noteId}/edit`);
                            setTimeout(() => location.reload(), 500); 
                        }
                    }
                } catch (error) {
                    saveNoteOffline(data);
                }
            } 
            else {
                saveNoteOffline(data);
            }
        }

        function saveNoteOffline(data) {
            if (!localDB) return;
            const transaction = localDB.transaction(['offline_notes'], 'readwrite');
            const store = transaction.objectStore('offline_notes');
            store.put(data);
            
            const now = new Date();
            statusText.innerHTML = `<span class="text-secondary">●</span> Đã lưu cục bộ (Ngoại tuyến) lúc ${now.getHours()}:${now.getMinutes().toString().padStart(2, '0')}`;
        }

        function syncOfflineNotes() {
            if (!localDB) return;
            const transaction = localDB.transaction(['offline_notes'], 'readonly');
            const store = transaction.objectStore('offline_notes');
            const getRequest = store.getAll();

            getRequest.onsuccess = async function() {
                const notes = getRequest.result;
                if (notes.length > 0) {
                    statusText.innerHTML = '<span class="text-info">●</span> Đang đồng bộ dữ liệu...';
                    
                    for (const note of notes) {
                        let url = note.noteId ? `/notes/${note.noteId}` : '/notes';
                        let method = note.noteId ? 'PUT' : 'POST';
                        let syncData = { title: note.title, content: note.content };
                        
                        if (method === 'PUT') syncData._method = 'PUT';

                        try {
                            const response = await fetch(url, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: JSON.stringify(syncData)
                            });

                            if (response.ok) {
                                const deleteTx = localDB.transaction(['offline_notes'], 'readwrite');
                                deleteTx.objectStore('offline_notes').delete(note.local_id);
                            }
                        } catch (err) {
                            console.error("Lỗi đồng bộ: ", err);
                        }
                    }
                    statusText.innerHTML = '<span class="text-success">●</span> Đã đồng bộ hoàn tất!';
                    
                    if (!noteId) {
                        setTimeout(() => location.reload(), 1000);
                    }
                }
            };
        }

        window.addEventListener('online', function() {
            syncOfflineNotes();
        });
    });

    async function togglePin() {
        if (!noteId) {
            alert("Vui lòng đợi ghi chú lưu lần đầu tiên trước khi ghim!");
            return;
        }

        const response = await fetch(`/notes/${noteId}/pin`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const result = await response.json();
        if (result.success) {
            const pinBtn = document.getElementById('pin-btn');
            const pinIcon = document.getElementById('pin-icon');
            if (result.is_pinned) {
                pinBtn.classList.replace('btn-outline-danger', 'btn-danger');
                pinIcon.innerHTML = '<i class="bi bi-pin-fill"></i> Đã ghim';
            } else {
                pinBtn.classList.replace('btn-danger', 'btn-outline-danger');
                pinIcon.innerHTML = '<i class="bi bi-pin-angle"></i> Ghim';
            }
        }
    }

    async function toggleLabel(labelId, btnElement) {
        if (!noteId) {
            alert("Vui lòng gõ nội dung để ghi chú tự động lưu trước khi gắn nhãn!");
            return;
        }
        
        const response = await fetch(`/notes/${noteId}/labels`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ label_id: labelId })
        });
        
        const result = await response.json();
        if (result.success) {
            if (btnElement.classList.contains('btn-primary')) {
                btnElement.classList.replace('btn-primary', 'btn-light');
                btnElement.classList.add('text-secondary', 'border');
            } else {
                btnElement.classList.replace('btn-light', 'btn-primary');
                btnElement.classList.remove('text-secondary', 'border');
            }
        }
    }

    async function createLabel() {
        const nameInput = document.getElementById('new-label-name');
        const name = nameInput.value.trim();
        if (!name) return;

        const response = await fetch('/labels', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ name: name })
        });

        const result = await response.json();
        if (result.success) {
            const container = document.getElementById('labels-container');
            const newBtn = document.createElement('button');
            newBtn.type = 'button';
            newBtn.className = 'btn btn-sm rounded-pill fw-semibold shadow-sm btn-light text-secondary border';
            newBtn.innerText = result.label.name;
            newBtn.onclick = function() { toggleLabel(result.label.id, this); };
            
            container.appendChild(newBtn);
            nameInput.value = '';
        }
    }

    async function togglePassword() {
        if (!noteId) {
            alert("Vui lòng đợi ghi chú lưu lần đầu tiên trước khi đặt mật khẩu!");
            return;
        }

        const lockBtn = document.getElementById('lock-btn');
        const isLocked = lockBtn.classList.contains('btn-dark'); // Kiểm tra trạng thái hiện tại

        let action = '';
        let password = '';

        if (isLocked) {
            if (!confirm("Bạn có chắc chắn muốn GỠ BỎ mật khẩu của ghi chú này không?")) return;
            action = 'remove';
        } else {
            password = prompt("Nhập mật khẩu để bảo vệ ghi chú này (tối thiểu 4 ký tự):");
            if (!password) return;
            if (password.length < 4) {
                alert("Mật khẩu phải có ít nhất 4 ký tự!");
                return;
            }
            action = 'set';
        }

        const response = await fetch(`/notes/${noteId}/password`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ action: action, password: password })
        });

        const result = await response.json();
        
        if (result.success) {
            const lockIcon = document.getElementById('lock-icon');
            if (result.is_locked) {
                lockBtn.classList.replace('btn-outline-dark', 'btn-dark');
                lockIcon.innerHTML = '<i class="bi bi-lock-fill"></i> Đã khóa';
                alert("Đã khóa ghi chú thành công!");
            } else {
                lockBtn.classList.replace('btn-dark', 'btn-outline-dark');
                lockIcon.innerHTML = '<i class="bi bi-unlock"></i> Khóa';
                alert("Đã gỡ mật khẩu thành công!");
            }
        }
    }

    async function executeShare() {
        if (!noteId) return alert("Hãy lưu ghi chú trước khi chia sẻ!");
        
        const email = document.getElementById('share-email').value;
        const mode = document.getElementById('share-mode').value;

        const response = await fetch(`/notes/${noteId}/share`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ email: email, mode: mode })
        });

        const result = await response.json();
        alert(result.message);
        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('shareModal')).hide();
        }
    }
</script>

<div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Chia sẻ ghi chú</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email người nhận</label>
                    <input type="email" id="share-email" class="form-control" placeholder="nhap-email@example.com">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Quyền truy cập</label>
                    <select id="share-mode" class="form-select">
                        <option value="view">Chỉ xem</option>
                        <option value="edit">Được quyền chỉnh sửa</option>
                    </select>
                </div>
                <button type="button" class="btn btn-primary w-100 fw-bold py-2" onclick="executeShare()">Gửi lời mời chia sẻ</button>
            </div>
        </div>
    </div>
</div>
@endsection