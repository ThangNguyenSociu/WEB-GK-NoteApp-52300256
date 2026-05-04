<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
    }

    public function create() {
        $labels = Auth::user()->labels;
        return view('notes.form', compact('labels')); 
    }

    public function edit(Note $note) {
        $isOwner = $note->user_id === Auth::id();
        $sharedAccess = Auth::user()->sharedNotes()->where('note_id', $note->id)->first();

        if (!$isOwner && !$sharedAccess) {
            abort(403, 'Bạn không có quyền truy cập ghi chú này.');
        }

        if ($note->password && !session("unlocked_note_{$note->id}")) {
            return redirect()->route('notes.unlockForm', $note->id);
        }

        $labels = Auth::user()->labels;
        
        $readonly = !$isOwner && ($sharedAccess->pivot->mode === 'view');
        $isGuest = !$isOwner;

        return view('notes.form', compact('note', 'labels', 'readonly', 'isGuest'));
    }

    public function store(Request $request) {
        $note = Auth::user()->notes()->create([
            'title' => $request->title ?? 'Ghi chú không tên',
            'content' => $request->content ?? '',
        ]);

        return response()->json([
            'success' => true, 
            'id' => $note->id, 
            'message' => 'Đã tạo mới'
        ]);
    }

    public function update(Request $request, Note $note) {
        $isOwner = $note->user_id === Auth::id();
        $sharedAccess = Auth::user()->sharedNotes()->where('note_id', $note->id)->first();

        if (!$isOwner) {
            if (!$sharedAccess || $sharedAccess->pivot->mode !== 'edit') {
                return response()->json(['success' => false, 'message' => 'Bạn chỉ có quyền xem!'], 403);
            }
        }

        $note->title = $request->title ?? 'Ghi chú không tên';
        $note->content = $request->content ?? '';

        if ($request->hasFile('image')) {
            if ($note->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($note->image);
            }
            $path = $request->file('image')->store('notes_images', 'public');
            $note->image = $path;
        }

        $note->save();
        return response()->json([
            'success' => true, 
            'message' => 'Đã lưu thay đổi',
            'image_url' => $note->image ? asset('storage/' . $note->image) : null
        ]);
    }

    public function togglePin(Note $note){
        if ($note->user_id !== Auth::id()) return response()->json(['success' => false], 403);
        $note->update(['is_pinned' => !$note->is_pinned]);
        return response()->json([
            'success' => true,
            'is_pinned' => $note->is_pinned,
            'message' => $note->is_pinned ? 'Đã ghim' : 'Đã bỏ ghim'
        ]);
    }

    public function destroy(Note $note) {
        if ($note->user_id !== Auth::id()) return response()->json(['success' => false], 403);
        $note->delete();
        return redirect()->route('home')->with('success', 'Ghi chú đã được xóa.');
    }

    public function toggleLabel(Request $request, Note $note) {
        if ($note->user_id !== Auth::id()) return response()->json(['success' => false], 403);
        $note->labels()->toggle($request->label_id);
        return response()->json(['success' => true]);
    }

    public function updatePassword(Request $request, Note $note) {
        if ($note->user_id !== Auth::id()) return response()->json(['success' => false], 403);

        if ($request->action === 'set') {
            $request->validate(['password' => 'required|string|min:4']); 
            $note->update(['password' => bcrypt($request->password)]);
            
            return response()->json(['success' => true, 'is_locked' => true]);
        } 
        
        if ($request->action === 'remove') {
            $note->update(['password' => null]);
            return response()->json(['success' => true, 'is_locked' => false]);
        }
    }

    public function unlockForm(Note $note) {
        $isOwner = $note->user_id === Auth::id();
        $sharedAccess = Auth::user()->sharedNotes()->where('note_id', $note->id)->first();

        if (!$isOwner && !$sharedAccess) abort(403);
        
        if (!$note->password || session("unlocked_note_{$note->id}")) {
            return redirect()->route('notes.edit', $note->id);
        }

        return view('notes.unlock', compact('note'));
    }

    public function unlock(Request $request, Note $note) {
        $isOwner = $note->user_id === Auth::id();
        $sharedAccess = Auth::user()->sharedNotes()->where('note_id', $note->id)->first();

        if (!$isOwner && !$sharedAccess) abort(403);

        if (Hash::check($request->password, $note->password)) {
            session(["unlocked_note_{$note->id}" => true]);
            return redirect()->route('notes.edit', $note->id);
        }

        return back()->withErrors(['password' => 'Mật khẩu không chính xác!']);
    }

    public function share(Request $request, Note $note) {
        if ($note->user_id !== Auth::id()) return response()->json(['success' => false], 403);
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'mode' => 'required|in:view,edit'
        ]);

        $userToShare = User::where('email', $request->email)->first();
        if ($userToShare->id === Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Bạn không thể tự chia sẻ cho chính mình.'], 422);
        }
        $note->sharedWith()->syncWithoutDetaching([
            $userToShare->id => ['mode' => $request->mode]
        ]);
        return response()->json(['success' => true, 'message' => 'Đã chia sẻ thành công!']);
    }
    
}