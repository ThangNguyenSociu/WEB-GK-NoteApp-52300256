<?php

namespace App\Http\Controllers;

use App\Models\Label;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LabelController extends Controller
{
    public function index()
    {
        $labels = Auth::user()->labels()->orderBy('name')->get();
        return view('labels.index', compact('labels'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:50']);
        $label = Auth::user()->labels()->create(['name' => $request->name]);
        return back()->with('success', 'Đã thêm nhãn mới');
    }

    public function update(Request $request, Label $label)
    {
        if ($label->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền sửa nhãn này.');
        }

        $request->validate(['name' => 'required|string|max:50']);
        $label->update(['name' => $request->name]);

        return back()->with('success', 'Đã đổi tên nhãn thành công!');
    }

    public function destroy(Label $label)
    {
        if ($label->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền xóa nhãn này.');
        }

    
        $label->delete();

        return back()->with('success', 'Đã xóa nhãn!');
    }
}