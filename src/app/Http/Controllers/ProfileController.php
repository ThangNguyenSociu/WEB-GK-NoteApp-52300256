<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;    // <-- DÒNG NÀY ĐỂ FIX LỖI "Class Auth not found"
use Illuminate\Support\Facades\Storage; // <-- DÒNG NÀY ĐỂ XỬ LÝ LƯU ẢNH AVATAR

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'note_color' => 'required|string|max:7',
            'font_size' => 'required|in:small,medium,large',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        $user->name = $request->name;
        $user->note_color = $request->note_color;
        $user->font_size = $request->font_size;
        
        $user->save();

        return redirect()->back()->with('success', 'Cập nhật hồ sơ thành công!');
    }
}